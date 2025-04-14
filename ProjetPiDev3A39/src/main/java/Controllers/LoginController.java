package Controllers;

import entite.Utilisateur;
import service.UtilisateurService;
import util.SessionManager;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.fxml.FXMLLoader;
import javafx.stage.Stage;

import java.io.IOException;

public class LoginController {

    @FXML private TextField txtEmail;
    @FXML private PasswordField txtPassword;
    private UtilisateurService utilisateurService = new UtilisateurService();
    @FXML private Button btnLogin;
    @FXML private Hyperlink forgotPasswordButton;
    @FXML private Hyperlink inscButton;
    private final UtilisateurService service = new UtilisateurService();

    @FXML
    private void handleLogin() {
        String email = txtEmail.getText().trim();
        String password = txtPassword.getText().trim();

        if (email.isEmpty() || password.isEmpty()) {
            showAlert("Erreur", "Veuillez entrer un email et un mot de passe.");
            return;
        }

        // Vérifier les identifiants
        Utilisateur utilisateur = utilisateurService.login(email, password);
        if (utilisateur!= null) {

            // Récupérer le type d'utilisateur
            String userType = utilisateurService.getUserType(email);
            if (userType == null) {
                showAlert("Erreur", "Utilisateur non trouvé ou type non défini.");
                return;
            }

            try {
                // Rediriger en fonction du type d'utilisateur
                if (userType.equals("admin")) {
                    SessionManager.setCurrentUser(utilisateur);
                    // Rediriger vers le back-office pour les admins
                    FXMLLoader loader = new FXMLLoader(getClass().getResource("/admin_dashboard.fxml"));
                    Parent root = loader.load();
                    Stage stage = (Stage) txtEmail.getScene().getWindow();
                    stage.setScene(new Scene(root));
                    stage.setTitle("Administration");
                } else {
                    // Vérifier si le compte est vérifié
                    if (!utilisateur.isVerified()) {
                        showAlert("Erreur", "Votre compte n'est pas encore vérifié. Veuillez vérifier votre email pour activer votre compte.");
                        goToVerify();
                        return;
                    }
                    SessionManager.setCurrentUser(utilisateur);
                    // Rediriger vers une page utilisateur standard pour les non-admins
                    FXMLLoader loader = new FXMLLoader(getClass().getResource("/acceuil.fxml"));
                    Parent root = loader.load();
                    Stage stage = (Stage) txtEmail.getScene().getWindow();
                    stage.setScene(new Scene(root));
                    stage.setTitle("Bienvenue");
                }
            } catch (Exception e) {
                e.printStackTrace();
                showAlert("Erreur", "Impossible de charger la page suivante.");
            }
        } else {
            showAlert("Erreur", "Email ou mot de passe incorrect.");
        }
    }
    @FXML
    private void goToVerify() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/verify.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) txtEmail.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Vérification du compte");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de charger la page de vérification.");
        }
    }
    @FXML
    private void goTosign() {
        try {
            // Charger la vue forgot-password-view.fxml
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/signup.fxml"));
            Parent root = loader.load();
            Stage stage = new Stage();
            stage.setScene(new Scene(root));
            stage.setTitle("Inscription");
            stage.show();

            // Fermer la fenêtre de connexion si nécessaire
            Stage loginStage = (Stage) inscButton.getScene().getWindow();
            loginStage.close();
        } catch (Exception e) {
            e.printStackTrace();
            // Afficher un message d'erreur à l'utilisateur
            showAlert("Erreur", "Impossible de charger la page de réinitialisation.");
        }

    }

    @FXML
    private void handleForgotPassword() {
        try {
            // Charger la vue forgot-password-view.fxml
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/forgot_password.fxml"));
            Parent root = loader.load();
            Stage stage = new Stage();
            stage.setScene(new Scene(root));
            stage.setTitle("Réinitialiser le mot de passe");
            stage.show();

            // Fermer la fenêtre de connexion si nécessaire
            Stage loginStage = (Stage) forgotPasswordButton.getScene().getWindow();
            loginStage.close();
        } catch (Exception e) {
            e.printStackTrace();
            // Afficher un message d'erreur à l'utilisateur
            showAlert("Erreur", "Impossible de charger la page de réinitialisation.");
        }

    }
    private void showAlert(String title, String message) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}
