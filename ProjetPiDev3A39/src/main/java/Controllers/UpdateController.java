package Controllers;

import entite.Utilisateur;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.control.TextField;
import javafx.scene.layout.AnchorPane;
import javafx.stage.Stage;
import service.UtilisateurService;
import util.SessionManager;

import java.io.IOException;
import java.net.URL;
import java.util.ResourceBundle;

public class UpdateController implements Initializable {
    @FXML private AnchorPane rootPane;

    @FXML private TextField txtNom;
    @FXML private TextField txtPrenom;
    @FXML private TextField txtAge;
    @FXML private TextField txtNumeroTelephone;
    @FXML private Button updateButton; // Assurez-vous que c'est le bon bouton utilisé dans le FXML
    @FXML private Button modifierButton; // Vérifiez si ce bouton est utilisé ou non

    private final UtilisateurService utilisateurService = new UtilisateurService();
    private Utilisateur utilisateur;

    @Override
    public void initialize(URL location, ResourceBundle resources) {
        rootPane.setPrefWidth(javafx.stage.Screen.getPrimary().getBounds().getWidth());
        rootPane.setPrefHeight(javafx.stage.Screen.getPrimary().getBounds().getHeight());
        // Initialiser l'utilisateur avec les données de la session
        utilisateur = SessionManager.getCurrentUser();
        if (utilisateur != null) {
            // Pré-remplir les champs avec les données de l'utilisateur
            txtNom.setText(utilisateur.getNom() != null ? utilisateur.getNom() : "");
            txtPrenom.setText(utilisateur.getPrenom() != null ? utilisateur.getPrenom() : "");
            txtAge.setText(String.valueOf(utilisateur.getAge() > 0 ? utilisateur.getAge() : ""));
            txtNumeroTelephone.setText(utilisateur.getNumeroTelephone() != null ? utilisateur.getNumeroTelephone() : "");
        } else {
            showAlert("Erreur", "Aucun utilisateur connecté. Veuillez vous reconnecter.");
        }
    }

    private boolean isAgeValid(String ageStr) {
        try {
            int age = Integer.parseInt(ageStr);
            return age > 0;
        } catch (NumberFormatException e) {
            return false;
        }
    }

    private boolean isPhoneValid(String phone) {
        return phone.matches("^\\d{8}$");
    }

    @FXML
    private void handleUpdate() {
        // Vérifier que l'utilisateur est bien initialisé
        if (utilisateur == null) {
            showAlert("Erreur", "Utilisateur non connecté. Veuillez vous reconnecter.");
            return;
        }

        String nom = txtNom.getText().trim();
        String prenom = txtPrenom.getText().trim();
        String ageText = txtAge.getText().trim();
        String numeroTelephone = txtNumeroTelephone.getText().trim();

        // Validation des champs
        if (nom.isEmpty() || prenom.isEmpty() || ageText.isEmpty() || numeroTelephone.isEmpty()) {
            showAlert("Erreur", "Veuillez remplir tous les champs.");
            return;
        }

        // Valider que l'âge est un entier
        int age;
        try {
            age = Integer.parseInt(ageText);
            if (age <= 0) {
                showAlert("Erreur", "L'âge doit être un nombre positif.");
                return;
            }
        } catch (NumberFormatException e) {
            showAlert("Erreur", "L'âge doit être un nombre entier valide.");
            return;
        }

        if (!isPhoneValid(numeroTelephone)) {
            showAlert("Numéro de téléphone invalide", "Le numéro doit contenir exactement 8 chiffres.");
            return;
        }

        // Mettre à jour l'utilisateur
        utilisateur.setNom(nom);
        utilisateur.setPrenom(prenom);
        utilisateur.setAge(age);
        utilisateur.setNumeroTelephone(numeroTelephone);

        boolean updated = utilisateurService.update(utilisateur);
        if (updated) {
            // Afficher un message de confirmation
            Alert alert = new Alert(Alert.AlertType.INFORMATION);
            alert.setTitle("Mise à jour réussie");
            alert.setHeaderText(null);
            alert.setContentText("Votre profil a été modifié avec succès !");
            alert.showAndWait();

            // Retourner à la page d'accueil après la mise à jour
            handleCancel();
        } else {
            showAlert("Erreur", "Échec de la mise à jour du profil. Veuillez réessayer.");
        }
    }

    @FXML
    private void handleCancel() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/HomeFront.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) updateButton.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Accueil");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert("Erreur", "Impossible de retourner à la page d'accueil.");
        }
    }

    // Méthode pour initialiser l'utilisateur à modifier (peut être utilisée si l'utilisateur est passé d'une autre page)
    public void setUtilisateur(Utilisateur utilisateur) {
        this.utilisateur = utilisateur;
        if (utilisateur != null) {
            // Pré-remplir le formulaire avec les données de l'utilisateur
            txtNom.setText(utilisateur.getNom() != null ? utilisateur.getNom() : "");
            txtPrenom.setText(utilisateur.getPrenom() != null ? utilisateur.getPrenom() : "");
            txtAge.setText(String.valueOf(utilisateur.getAge() > 0 ? utilisateur.getAge() : ""));
            txtNumeroTelephone.setText(utilisateur.getNumeroTelephone() != null ? utilisateur.getNumeroTelephone() : "");
        }
    }

    private void showAlert(String titre, String message) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(titre);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}