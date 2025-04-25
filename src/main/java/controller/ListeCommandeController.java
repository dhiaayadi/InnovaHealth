package controller;

import javafx.fxml.FXML;
import javafx.fxml.Initializable;
import javafx.scene.control.*;
import javafx.scene.layout.StackPane;
import javafx.scene.layout.VBox;
import javafx.scene.web.WebView;
import javafx.scene.control.cell.PropertyValueFactory;
import java.net.URL;
import java.util.ResourceBundle;

public class ListeCommandeController implements Initializable {

    // Références aux éléments FXML
    @FXML private ScrollPane offresPane;
    @FXML private StackPane commandesPane;

    // Boutons de navigation
    @FXML private Button dashboardBtn;
    @FXML private Button homeBtn;
    @FXML private Button offresBtn;
    @FXML private Button sponsorsBtn;
    @FXML private Button commandesBtn;

    // Champs du formulaire de commande
    @FXML private TextField nomField;
    @FXML private TextField prenomField;
    @FXML private TextField emailField;
    @FXML private TextField adresseField;
    @FXML private TextArea remarquesArea;
    @FXML private WebView mapView;

    // Panier
    @FXML private VBox cartItemsList;
    @FXML private Label totalLabel;
    @FXML private Button confirmButton;

    @Override
    public void initialize(URL location, ResourceBundle resources) {
        // Initialiser la vue
        setupNavigation();
        setupCommandesView();
    }

    private void setupNavigation() {
        // Gestion des boutons de navigation
        dashboardBtn.setOnAction(e -> showDashboard());
        homeBtn.setOnAction(e -> showHome());
        offresBtn.setOnAction(e -> showOffres());
        sponsorsBtn.setOnAction(e -> showSponsors());
        commandesBtn.setOnAction(e -> showCommandes());
    }

    private void setupCommandesView() {
        // Initialiser la vue des commandes
        // Vous pouvez configurer la carte ici
        // mapView.getEngine().load("https://www.openstreetmap.org/");

        // Configurer le panier
        // cartItemsList.getChildren().add(...);

        // Mettre à jour le total
        updateTotal();
    }

    // Méthodes pour afficher les différentes vues
    private void showDashboard() {
        offresPane.setVisible(false);
        commandesPane.setVisible(false);
        // Ajouter d'autres panneaux si nécessaire
    }

    private void showHome() {
        offresPane.setVisible(false);
        commandesPane.setVisible(false);
        // Ajouter d'autres panneaux si nécessaire
    }

    private void showOffres() {
        offresPane.setVisible(true);
        commandesPane.setVisible(false);
    }

    private void showSponsors() {
        offresPane.setVisible(false);
        commandesPane.setVisible(false);
        // Ajouter le panneau des sponsors si nécessaire
    }

    private void showCommandes() {
        offresPane.setVisible(false);
        commandesPane.setVisible(true);
    }

    // Méthode pour gérer la confirmation de commande
    @FXML
    private void handleConfirmOrder() {
        // Valider les champs
        if (validateForm()) {
            // Traiter la commande
            processOrder();

            // Afficher une confirmation
            showConfirmation();
        }
    }

    private boolean validateForm() {
        // Implémenter la validation des champs
        return true;
    }

    private void processOrder() {
        // Implémenter le traitement de la commande
    }

    private void showConfirmation() {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle("Commande confirmée");
        alert.setHeaderText("Votre commande a été enregistrée avec succès");
        alert.setContentText("Vous recevrez un email de confirmation sous peu.");
        alert.showAndWait();
    }

    private void updateTotal() {
        // Calculer le total du panier
        double total = 0.0; // Remplacer par le calcul réel

        // Mettre à jour le label
        totalLabel.setText(String.format("Total: %.2f TND", total));
    }

    // Méthodes supplémentaires pour gérer le panier, etc.
}