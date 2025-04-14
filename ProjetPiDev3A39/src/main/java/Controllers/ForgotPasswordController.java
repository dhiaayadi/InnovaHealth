package Controllers;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Hyperlink;
import javafx.scene.control.TextField;
import javafx.stage.Stage;
import service.EmailService;
import service.UtilisateurService;

import java.io.IOException;

public class ForgotPasswordController {

    @FXML
    private TextField txtEmail;
    @FXML
    private Hyperlink loginLink;

    private UtilisateurService utilisateurService = new UtilisateurService();

    @FXML
    private void handleSendEmail() {
        String email = txtEmail.getText();

        if (!email.matches("^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+$")) {
            showAlert("Erreur", "Adresse email invalide.");
            return;
        }

        if (!utilisateurService.emailExiste(email)) {
            showAlert("Erreur", "Aucun compte n'est associé à cet email.");
            return;
        }

        // Générer un code de réinitialisation
        String code = utilisateurService.genererCodeReinitialisation(email);
        if (code == null) {
            showAlert("Erreur", "Échec de la génération du code de réinitialisation.");
            return;
        }

        // Envoyer le code par e-mail
        boolean emailEnvoye = EmailService.envoyerEmail(
                email,
                "Réinitialisation de mot de passe",
                "Utilisez ce code pour réinitialiser votre mot de passe : " + code +
                        "\nCe code est valide pendant 15 minutes."
        );

        if (emailEnvoye) {
            showAlert("Succès", "Un code de réinitialisation a été envoyé à votre e-mail !");
            // Rediriger vers la fenêtre de saisie du code
            try {
                FXMLLoader loader = new FXMLLoader(getClass().getResource("/reset-password-view.fxml"));
                Parent root = loader.load();
                ResetPasswordController controller = loader.getController();
                controller.setEmail(email); // Passer l'e-mail au nouveau contrôleur
                Stage stage = (Stage) txtEmail.getScene().getWindow();
                stage.setScene(new Scene(root));
                stage.setTitle("Saisir le code de réinitialisation");
            } catch (Exception e) {
                e.printStackTrace();
                showAlert("Erreur", "Impossible de charger la fenêtre de réinitialisation.");
            }
        } else {
            showAlert("Erreur", "Échec de l'envoi de l'email.");
        }
    }
    @FXML
    private void returnToLogin() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) loginLink.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Connexion");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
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
