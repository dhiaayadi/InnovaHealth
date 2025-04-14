package Controllers;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.TextField;
import javafx.stage.Stage;
import service.UtilisateurService;

import java.io.IOException;

public class VerifyController {

    @FXML private TextField emailField;
    @FXML private TextField codeField;

    private final UtilisateurService utilisateurService = new UtilisateurService();

    @FXML
    private void verifyAccount() {
        String email = emailField.getText().trim();
        String code = codeField.getText().trim();

        if (email.isEmpty() || code.isEmpty()) {
            showAlert("Erreur", "Veuillez remplir tous les champs.");
            return;
        }

        boolean verified = utilisateurService.verifyUser(email, code);
        if (verified) {
            showAlert("Succès", "Votre compte a été vérifié avec succès ! Vous pouvez maintenant vous connecter.");
            goToLogin();
        } else {
            showAlert("Erreur", "Échec de la vérification. Vérifiez votre email et votre code.");
        }
    }

    @FXML
    private void goToLogin() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/login.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) emailField.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Connexion");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de charger la page de connexion.");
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