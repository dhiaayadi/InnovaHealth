package controller;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.layout.VBox;
import java.io.IOException;

public class DashboardController {

    @FXML
    private VBox contentArea;
    @FXML
    private Button statistiquesButton;

    // Action sur bouton Statistiques
    @FXML
    private void allerVersStatistiques() {
        loadPage("/statistiques.fxml");
    }

    // Action sur bouton Services (optionnel si tu veux afficher Services sans casser la scène)
    @FXML
    private void afficherServices() {
        loadPage("/serviceContent.fxml"); // ⚡ ici ce serait mieux d'avoir un petit fichier de contenu service
    }

    // Action sur bouton RendezVous (si tu l'ajoutes)
    @FXML
    private void afficherRendezVous() {
        loadPage("/rendezvousContent.fxml"); // ⚡ idem pour rendezvous
    }



    // Méthode générique pour charger un contenu dans la zone centrale
    private void loadPage(String path) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(path));
            Parent view = loader.load();

            contentArea.getChildren().clear();
            contentArea.getChildren().add(view);

        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de charger la page : " + path);
        }
    }



    // Méthode pour afficher une alerte simple
    private void showAlert(String title, String message) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }


}
