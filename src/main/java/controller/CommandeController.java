package controller;

import entite.Offre;
import entite.commande;
import service.commandeService;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;

import java.time.LocalDateTime;
import java.util.Map;

public class CommandeController {

    @FXML private TextField nomField;
    @FXML private TextField prenomField;
    @FXML private TextField emailField;
    @FXML private TextField adresseField;
    @FXML private TextField latitudeField;
    @FXML private TextField longitudeField;
    @FXML private TextArea remarquesArea;
    @FXML private VBox cartItemsList;
    @FXML private Label totalLabel;
    @FXML private Button confirmButton;

    private Map<Offre, Integer> cartItems;
    private final commandeService commandeService = new commandeService();
    private double totalPrice;

    @FXML
    public void initialize() {
        if (cartItems != null) {
            displayCartItems();
        }
    }

    // Method to set cart items from ListeOffreController
    public void setCartItems(Map<Offre, Integer> cartItems) {
        this.cartItems = cartItems;
    }

    private void displayCartItems() {
        cartItemsList.getChildren().clear();
        totalPrice = 0.0;

        // Add header row
        HBox headerRow = new HBox(10);
        headerRow.getStyleClass().add("checkout-item-header");
        headerRow.setAlignment(javafx.geometry.Pos.CENTER_LEFT);

        Label headerTitle = new Label("Offre");
        headerTitle.getStyleClass().add("checkout-header-label");
        headerTitle.setPrefWidth(100);

        Label headerQuantity = new Label("Qté");
        headerQuantity.getStyleClass().add("checkout-header-label");
        headerQuantity.setPrefWidth(50);

        Label headerPrice = new Label("Prix");
        headerPrice.getStyleClass().add("checkout-header-label");
        headerPrice.setPrefWidth(80);

        headerRow.getChildren().addAll(headerTitle, headerQuantity, headerPrice);
        cartItemsList.getChildren().add(headerRow);

        // Add cart items
        int index = 0;
        for (Map.Entry<Offre, Integer> entry : cartItems.entrySet()) {
            Offre offer = entry.getKey();
            int quantity = entry.getValue();
            HBox itemRow = new HBox(10);
            itemRow.setAlignment(javafx.geometry.Pos.CENTER_LEFT);
            itemRow.getStyleClass().add("checkout-item-row");
            if (index % 2 == 0) {
                itemRow.getStyleClass().add("checkout-item-row-even");
            }

            Label titleLabel = new Label(offer.getTitre());
            titleLabel.getStyleClass().add("checkout-item-title");
            titleLabel.setPrefWidth(100);
            titleLabel.setWrapText(true);

            Label quantityLabel = new Label("x" + quantity);
            quantityLabel.getStyleClass().add("checkout-item-quantity");
            quantityLabel.setPrefWidth(50);

            double discountedPrice = calculateDiscountedPrice(offer);
            Label priceLabel = new Label(String.format("%.2f TND", discountedPrice));
            priceLabel.getStyleClass().add("checkout-item-price");
            priceLabel.setPrefWidth(80);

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
            String latitudeText = latitudeField.getText().trim();
            String longitudeText = longitudeField.getText().trim();

            if (nom.isEmpty() || prenom.isEmpty() || email.isEmpty() || adresse.isEmpty()) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez remplir tous les champs obligatoires (Nom, Prénom, Email, Adresse).");
                return;
            }

            double latitude;
            double longitude;
            try {
                latitude = latitudeText.isEmpty() ? 0.0 : Double.parseDouble(latitudeText);
                longitude = longitudeText.isEmpty() ? 0.0 : Double.parseDouble(longitudeText);
            } catch (NumberFormatException e) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Latitude et Longitude doivent être des nombres valides.");
                return;
            }

            // Create commande object
            commande newCommande = new commande();
            newCommande.setNom(nom);
            newCommande.setPrenom(prenom);
            newCommande.setAdresseMail(email);
            newCommande.setAdresseComplete(adresse);
            newCommande.setRemarques(remarques);
            newCommande.setLatitude(latitude);
            newCommande.setLongitude(longitude);
            newCommande.setMontantTotal(totalPrice);
            newCommande.setCreatedAt(LocalDateTime.now());
            newCommande.setQrCodePath(""); // Placeholder for QR code path

            // Save commande using commandeService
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