package Controllers;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Label;
import javafx.stage.Stage;
import util.SessionManager;

import java.awt.event.ActionEvent;
import java.io.IOException;

public class AcceuilController {

    @FXML private Label lblBienvenue;

    @FXML
    public void initialize() {
        if (SessionManager.getCurrentUser() != null) {
            String nom = SessionManager.getCurrentUser().getNom();
            lblBienvenue.setText("Bienvenue, " + nom + " !");
        }
    }
    @FXML
    private void goToUpdate() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/update.fxml"));
            Parent root = loader.load();

            Stage stage = new Stage();
            stage.setTitle("Mise à jour de mes informations");
            stage.setScene(new Scene(root));
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }
    @FXML

    public void handleLogout(javafx.event.ActionEvent actionEvent) {
        // Supprimer la session
        SessionManager.clearSession();

        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) lblBienvenue.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Connexion");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }
}
