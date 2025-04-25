package controller;

import entite.Offre;
import entite.commande;
import service.commandeService;
import javafx.application.Platform;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import javafx.scene.web.WebEngine;
import javafx.scene.web.WebView;

import javax.mail.*;
import javax.mail.internet.InternetAddress;
import javax.mail.internet.MimeBodyPart;
import javax.mail.internet.MimeMessage;
import javax.mail.internet.MimeMultipart;
import java.time.LocalDateTime;
import java.util.Map;
import java.util.Properties;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;
import java.io.File;
import java.sql.SQLException;

import com.itextpdf.kernel.pdf.PdfDocument;
import com.itextpdf.kernel.pdf.PdfWriter;
import com.itextpdf.layout.Document;
import com.itextpdf.layout.element.Paragraph;
import com.itextpdf.layout.element.Text;

public class CommandeController {

    @FXML private TextField nomField;
    @FXML private TextField prenomField;
    @FXML private TextField emailField;
    @FXML private TextField adresseField;
    @FXML private TextArea remarquesArea;
    @FXML private VBox cartItemsList;
    @FXML private Label totalLabel;
    @FXML private Button confirmButton;
    @FXML private WebView mapView;

    private Map<Offre, Integer> cartItems;
    private commandeService commandeService;
    private double totalPrice;
    private double selectedLatitude;
    private double selectedLongitude;
    private final ExecutorService emailExecutor = Executors.newSingleThreadExecutor();

    public CommandeController() {
        this.commandeService = new commandeService();
    }

    @FXML
    public void initialize() {
        WebEngine webEngine = mapView.getEngine();
        webEngine.setJavaScriptEnabled(true);
        webEngine.setUserAgent("NovenaHealth/1.0 (JavaFX WebView)");
        webEngine.load(getClass().getResource("/map.html").toExternalForm());

        webEngine.setOnError(event -> {
            System.out.println("WebView Error: " + event.getMessage());
        });

        webEngine.setOnAlert(event -> {
            String data = event.getData();
            if (data.startsWith("location:")) {
                String[] parts = data.substring(9).split(",", 3);
                try {
                    selectedLatitude = Double.parseDouble(parts[0]);
                    selectedLongitude = Double.parseDouble(parts[1]);
                    String address = parts[2];
                    Platform.runLater(() -> {
                        adresseField.setText(address);
                    });
                } catch (Exception e) {
                    Platform.runLater(() -> {
                        showAlert(Alert.AlertType.ERROR, "Erreur", "Erreur lors de la récupération des coordonnées: " + e.getMessage());
                    });
                }
            } else if (data.startsWith("debug:")) {
                System.out.println("Map Debug: " + data.substring(6));
            }
        });

        if (cartItems != null) {
            displayCartItems();
        }
    }

    public void setCartItems(Map<Offre, Integer> cartItems) {
        this.cartItems = cartItems;
        if (cartItems != null) {
            displayCartItems();
        }
    }

    private void displayCartItems() {
        cartItemsList.getChildren().clear();
        totalPrice = 0.0;

        HBox headerRow = new HBox(10);
        headerRow.getStyleClass().add("checkout-item-header");
        headerRow.setAlignment(javafx.geometry.Pos.CENTER_LEFT);

        Label headerTitle = new Label("Offre");
        headerTitle.getStyleClass().add("checkout-header-label");
        headerTitle.setPrefWidth(150);

        Label headerQuantity = new Label("Qté");
        headerQuantity.getStyleClass().add("checkout-header-label");
        headerQuantity.setPrefWidth(60);

        Label headerPrice = new Label("Prix");
        headerPrice.getStyleClass().add("checkout-header-label");
        headerPrice.setPrefWidth(100);

        headerRow.getChildren().addAll(headerTitle, headerQuantity, headerPrice);
        cartItemsList.getChildren().add(headerRow);

        int index = 0;
        for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
            Offre offer = entry.getKey();
            int quantity = entry.getValue();
            HBox itemRow = new HBox(15);
            itemRow.setAlignment(javafx.geometry.Pos.CENTER_LEFT);
            itemRow.getStyleClass().add("checkout-item-row");
            if (index % 2 == 0) {
                itemRow.getStyleClass().add("checkout-item-row-even");
            }

            Label titleLabel = new Label(offer.getTitre());
            titleLabel.getStyleClass().add("checkout-item-title");
            titleLabel.setPrefWidth(150);
            titleLabel.setWrapText(true);

            Label quantityLabel = new Label("x" + quantity);
            quantityLabel.getStyleClass().add("checkout-item-quantity");
            quantityLabel.setPrefWidth(60);

            double discountedPrice = calculateDiscountedPrice(offer);
            Label priceLabel = new Label(String.format("%.2f TND", discountedPrice));
            priceLabel.getStyleClass().add("checkout-item-price");
            priceLabel.setPrefWidth(100);

            itemRow.getChildren().addAll(titleLabel, quantityLabel, priceLabel);
            cartItemsList.getChildren().add(itemRow);

            totalPrice += discountedPrice * quantity;
            index++;
        }

        totalLabel.setText(String.format("Total: %.2f TND", totalPrice));
    }

    private double calculateDiscountedPrice(Offre offer) {
        if (offer.getPrix() >= 0 && offer.getRemise() >= 0) {
            double discount = offer.getPrix() * (offer.getRemise() / 100.0);
            return offer.getPrix() - discount;
        }
        return 0.0;
    }

    @FXML
    private void handleConfirmOrder() {
        try {
            String nom = nomField.getText().trim();
            String prenom = prenomField.getText().trim();
            String email = emailField.getText().trim();
            String adresse = adresseField.getText().trim();
            String remarques = remarquesArea.getText().trim();

            if (nom.isEmpty() || prenom.isEmpty() || email.isEmpty() || adresse.isEmpty()) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez remplir tous les champs obligatoires (Nom, Prénom, Email, Adresse).");
                return;
            }

            if (!email.matches("^[A-Za-z0-9+_.-]+@(.+)$")) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez entrer une adresse email valide.");
                return;
            }

            if (selectedLatitude == 0.0 && selectedLongitude == 0.0) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez sélectionner une localisation sur la carte.");
                return;
            }

            commande newCommande = new commande();
            newCommande.setNom(nom);
            newCommande.setPrenom(prenom);
            newCommande.setAdresseMail(email);
            newCommande.setAdresseComplete(adresse);
            newCommande.setRemarques(remarques);
            newCommande.setLatitude(selectedLatitude);
            newCommande.setLongitude(selectedLongitude);
            newCommande.setMontantTotal(totalPrice);
            newCommande.setCreatedAt(LocalDateTime.now());
            newCommande.setQrCodePath("");

            commandeService.createCommande(newCommande);
            sendConfirmationEmail(newCommande, email, nom, prenom);

            showAlert(Alert.AlertType.INFORMATION, "Succès", "Commande enregistrée avec succès ! ID: " + newCommande.getId() + ". Un email de confirmation avec le PDF a été envoyé.");

            // Vider le panier et réinitialiser le compteur
            if (cartItems != null) {
                cartItems.clear();
            }

            // Fermer la fenêtre
            Stage stage = (Stage) confirmButton.getScene().getWindow();
            stage.close();

        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Erreur lors de l'enregistrement de la commande : " + e.getMessage());
        }
    }

    private String generateOrderPDF(commande commande, String nom, String prenom) throws Exception {
        String pdfPath = "order_" + commande.getId() + ".pdf";
        PdfWriter writer = new PdfWriter(pdfPath);
        PdfDocument pdf = new PdfDocument(writer);
        Document document = new Document(pdf);

        document.add(new Paragraph(new Text("Confirmation de Commande - Novena Health").setBold().setFontSize(16)));
        document.add(new Paragraph("ID de la commande : " + commande.getId()));
        document.add(new Paragraph("Client : " + prenom + " " + nom));
        document.add(new Paragraph("Date : " + commande.getCreatedAt()));
        document.add(new Paragraph("Adresse de livraison : " + commande.getAdresseComplete()));
        document.add(new Paragraph("Remarques : " + (commande.getRemarques().isEmpty() ? "Aucune" : commande.getRemarques())));
        document.add(new Paragraph("\nArticles commandés :"));

        for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
            Offre offer = entry.getKey();
            int quantity = entry.getValue();
            double discountedPrice = calculateDiscountedPrice(offer);
            document.add(new Paragraph("- " + offer.getTitre() + " (x" + quantity + ") : " + String.format("%.2f TND", discountedPrice * quantity)));
        }

        document.add(new Paragraph("\nMontant total : " + String.format("%.2f TND", commande.getMontantTotal())).setBold());
        document.close();
        return pdfPath;
    }

    private void sendConfirmationEmail(commande commande, String recipientEmail, String nom, String prenom) {
        final String senderEmail = "dhiaayadi25@gmail.com";
        final String senderPassword = "dgbujhjrrwonadnc";

        Properties props = new Properties();
        props.put("mail.smtp.auth", "true");
        props.put("mail.smtp.starttls.enable", "true");
        props.put("mail.smtp.host", "smtp.gmail.com");
        props.put("mail.smtp.port", "587");

        Session session = Session.getInstance(props, new Authenticator() {
            @Override
            protected PasswordAuthentication getPasswordAuthentication() {
                return new PasswordAuthentication(senderEmail, senderPassword);
            }
        });

        emailExecutor.submit(() -> {
            try {
                String pdfPath = generateOrderPDF(commande, nom, prenom);

                Message message = new MimeMessage(session);
                message.setFrom(new InternetAddress(senderEmail));
                message.setRecipients(Message.RecipientType.TO, InternetAddress.parse(recipientEmail));
                message.setSubject("Confirmation de votre commande - Novena Health");

                StringBuilder emailContent = new StringBuilder();
                emailContent.append("Cher(e) ").append(prenom).append(" ").append(nom).append(",\n\n");
                emailContent.append("Merci pour votre commande chez Novena Health ! Voici les détails de votre commande :\n\n");
                emailContent.append("ID de la commande : ").append(commande.getId()).append("\n");
                emailContent.append("Date : ").append(commande.getCreatedAt()).append("\n");
                emailContent.append("Adresse de livraison : ").append(commande.getAdresseComplete()).append("\n");
                emailContent.append("Remarques : ").append(commande.getRemarques().isEmpty() ? "Aucune" : commande.getRemarques()).append("\n\n");
                emailContent.append("Articles commandés :\n");

                for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
                    Offre offer = entry.getKey();
                    int quantity = entry.getValue();
                    double discountedPrice = calculateDiscountedPrice(offer);
                    emailContent.append("- ").append(offer.getTitre()).append(" (x").append(quantity).append(") : ")
                            .append(String.format("%.2f TND", discountedPrice * quantity)).append("\n");
                }

                emailContent.append("\nMontant total : ").append(String.format("%.2f TND", commande.getMontantTotal())).append("\n\n");
                emailContent.append("Vous trouverez en pièce jointe un PDF avec les détails de votre commande.\n");
                emailContent.append("Nous vous contacterons bientôt pour la livraison.\n");
                emailContent.append("Cordialement,\nL'équipe Novena Health");

                MimeBodyPart textPart = new MimeBodyPart();
                textPart.setText(emailContent.toString());

                MimeBodyPart attachmentPart = new MimeBodyPart();
                attachmentPart.attachFile(new File(pdfPath));
                attachmentPart.setFileName("Commande_" + commande.getId() + ".pdf");

                Multipart multipart = new MimeMultipart();
                multipart.addBodyPart(textPart);
                multipart.addBodyPart(attachmentPart);

                message.setContent(multipart);
                Transport.send(message);
                System.out.println("Email with PDF sent successfully to " + recipientEmail);

                new File(pdfPath).delete();

            } catch (Exception e) {
                Platform.runLater(() -> {
                    showAlert(Alert.AlertType.WARNING, "Avertissement", "Commande enregistrée, mais échec de l'envoi de l'email : " + e.getMessage());
                });
            }
        });
    }

    private void showAlert(Alert.AlertType type, String title, String content) {
        Platform.runLater(() -> {
            Alert alert = new Alert(type);
            alert.setTitle(title);
            alert.setHeaderText(null);
            alert.setContentText(content);
            alert.showAndWait();
        });
    }

    public void shutdown() {
        emailExecutor.shutdown();
        if (commandeService != null) {
            commandeService.close();
        }
    }
}