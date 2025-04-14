package Controllers;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.TextField;
import javafx.stage.Stage;
import service.UtilisateurService;

public class ResetPasswordController {

    @FXML
    private TextField codeField;

    @FXML
    private TextField newPasswordField;

    private String email; // Stocke l'e-mail de l'utilisateur
    private UtilisateurService utilisateurService = new UtilisateurService();

    public void setEmail(String email) {
        this.email = email;
    }

    @FXML
    private void handleResetPassword() {
        String code = codeField.getText().trim();
        String newPassword = newPasswordField.getText().trim();

        if (code.isEmpty() || newPassword.isEmpty()) {
            showAlert("Erreur", "Veuillez remplir tous les champs.");
            return;
        }

        // Vérifier le code
        if (utilisateurService.verifierCodeReinitialisation(email, code)) {
            // Mettre à jour le mot de passe
            if (utilisateurService.mettreAJourMotDePasse(email, newPassword)) {
                utilisateurService.marquerCodeCommeUtilise(email, code);
                showAlert("Succès", "Votre mot de passe a été réinitialisé !");
                handleBackToLogin();
            } else {
                showAlert("Erreur", "Échec de la mise à jour du mot de passe.");
            }
        } else {
            showAlert("Erreur", "Code invalide ou expiré.");
        }
    }
    @FXML
    private void handleBackToLogin() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) codeField.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Connexion");
        } catch (Exception e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de revenir à la connexion.");
        }
    }

    private void showAlert(String titre, String message) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle(titre);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}