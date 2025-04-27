package controller;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.layout.StackPane;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import java.io.IOException;


public class homeFrontController {

    @FXML private Button offresButton;
    @FXML private Button rendezVousButton;
    @FXML private Button gestionSuiviButton;
    @FXML private Button userButton;
    @FXML private VBox userMenu;
    @FXML private Button editProfileButton;
    @FXML private Button logoutButton;
    @FXML
    private StackPane mainPane;


    @FXML
    public void initialize() {
        userMenu.setVisible(false);
    }

    @FXML
    private void handleOffresButtonAction() {
        loadView("/ListOffres.fxml");
    }

    @FXML
    private void handleRendezVousButtonAction() {
        System.out.println("Rendez_Vous cliqué");
        // loadView("/RendezVous.fxml");
    }

    @FXML
    private void handleGestionSuiviButtonAction() {
        System.out.println("Gestion de suivi cliqué");
        // loadView("/GestionSuivi.fxml");
    }

    @FXML
    private void handleUserButtonAction() {
        userMenu.setVisible(!userMenu.isVisible());
    }

    @FXML
    private void handleEditProfileAction() {
        System.out.println("Modifier profil cliqué");
        // loadView("/EditProfile.fxml");
    }

    @FXML
    private void handleLogoutAction() {
        System.out.println("Déconnexion cliquée");
        // loadView("/Login.fxml");
    }

    @FXML
    private void goToFormRendezVous(javafx.event.ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Parent formPage = loader.load();

            // Récupérer la scène depuis le bouton cliqué
            Button clickedButton = (Button) event.getSource();
            Scene scene = clickedButton.getScene();

            // Changer la racine (root) de la scène
            scene.setRoot(formPage);

        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void handleMakeAppointment() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml")); // ✅ seulement FormRendezVous.fxml ici
            Scene scene = new Scene(loader.load());

            // Récupérer la fenêtre actuelle
            Stage stage = (Stage) userButton.getScene().getWindow(); // ✅ n'importe quel bouton dans Home.fxml

            // Changer la scène
            stage.setScene(scene);
            stage.setTitle("Ajouter un Rendez-vous"); // ✅ titre facultatif
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }
    @FXML
    private void handleServices() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FrontRendez.fxml"));
            Parent root = loader.load();

            Stage currentStage = (Stage) offresButton.getScene().getWindow();
            currentStage.setScene(new Scene(root));
            currentStage.setTitle("Nos Services");
            currentStage.show();
        } catch (IOException e) {
            e.printStackTrace();
        }
    }


    @FXML
    private void goHome() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/home.fxml"));
            Parent homePage = loader.load();
            Stage stage = (Stage) userButton.getScene().getWindow();
            stage.setScene(new Scene(homePage));
            stage.setTitle("Accueil - Innova Health");
        } catch (IOException e) {
            e.printStackTrace();
        }
    }




    private void loadView(String fxmlPath) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            Stage stage = (Stage) offresButton.getScene().getWindow();
            Scene scene = new Scene(root, 1233, 760);
            stage.setScene(scene);
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            System.err.println("Error loading FXML file: " + fxmlPath);
        }
    }
}