package controller;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.stage.Stage;

import java.io.IOException;

public class homeFrontController {

    @FXML private Button offresButton;
    @FXML private Button userButton;

    @FXML
    private void handleServices() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FrontRendez.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) offresButton.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Nos Services - INNOVA HEALTH");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void goToFormRendezVous(javafx.event.ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Parent formPage = loader.load();
            Button clickedButton = (Button) event.getSource();
            Scene scene = clickedButton.getScene();
            scene.setRoot(formPage);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void handleMakeAppointment() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Scene scene = new Scene(loader.load());
            Stage stage = (Stage) userButton.getScene().getWindow();
            stage.setScene(scene);
            stage.setTitle("Ajouter un Rendez-vous");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }
}
