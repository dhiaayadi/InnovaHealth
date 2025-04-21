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

import java.time.LocalDateTime;
import java.util.Map;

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
    private final commandeService commandeService = new commandeService();
    private double totalPrice;
    private double selectedLatitude;
    private double selectedLongitude;

    @FXML
    public void initialize() {
        // Configure WebView
        WebEngine webEngine = mapView.getEngine();
        webEngine.setJavaScriptEnabled(true); // Ensure JavaScript is enabled
        webEngine.setUserAgent("NovenaHealth/1.0 (JavaFX WebView)"); // Set a custom User-Agent

        // Load the map HTML file into WebView
        webEngine.load(getClass().getResource("/map.html").toExternalForm());

        // Debugging: Log WebView errors
        webEngine.setOnError(event -> {
            System.out.println("WebView Error: " + event.getMessage());
        });

        // Set up JavaScript bridge to receive location data
        webEngine.setOnAlert(event -> {
            String data = event.getData();
            if (data.startsWith("location:")) {
                String[] parts = data.substring(9).split(",", 3); // Split into 3 parts to handle address with commas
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

    // Method to set cart items from ListeOffreController
    public void setCartItems(Map<Offre, Integer> cartItems) {
        this.cartItems = cartItems;
        if (cartItems != null) {
            displayCartItems();
        }
    }

    private void displayCartItems() {
        cartItemsList.getChildren().clear();
        totalPrice = 0.0;

        // Add header row for cart items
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

        // Add cart items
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
            // Validate form inputs
            String nom = nomField.getText().trim();
            String prenom = prenomField.getText().trim();
            String email = emailField.getText().trim();
            String adresse = adresseField.getText().trim();
            String remarques = remarquesArea.getText().trim();

            if (nom.isEmpty() || prenom.isEmpty() || email.isEmpty() || adresse.isEmpty()) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez remplir tous les champs obligatoires (Nom, Prénom, Email, Adresse).");
                return;
            }

            // Validate email format
            if (!email.matches("^[A-Za-z0-9+_.-]+@(.+)$")) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez entrer une adresse email valide.");
                return;
            }

            // Check if a location was selected on the map
            if (selectedLatitude == 0.0 && selectedLongitude == 0.0) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez sélectionner une localisation sur la carte.");
                return;
            }

            // Create commande object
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

            // Save commande
            commandeService.createCommande(newCommande);

            // Show success message
            showAlert(Alert.AlertType.INFORMATION, "Succès", "Commande enregistrée avec succès ! ID: " + newCommande.getId());

            // Close the window
            Stage stage = (Stage) confirmButton.getScene().getWindow();
            stage.close();

        } catch (Exception e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Erreur lors de l'enregistrement de la commande : " + e.getMessage());
        }
    }

    private void showAlert(Alert.AlertType type, String title, String content) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(content);
        alert.showAndWait();
    }
}