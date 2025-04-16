package controller;

import entities.InscriptionFormation;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.Initializable;
import javafx.scene.control.*;
import javafx.scene.layout.AnchorPane;
import services.ServiceInscriptionFormation;

import java.net.URL;
import java.util.Optional;
import java.util.ResourceBundle;

public class inscriptionController implements Initializable {

    @FXML
    private Button btnAddInscription;

    @FXML
    private Button btnClearInscription;

    @FXML
    private AnchorPane inscriptionPane;

    @FXML
    private TextField txtEmail;

    @FXML
    private TextField txtNomm;

    @FXML
    private TextField txtPrenom;

    @FXML
    private TextField txtTelephone;

    private int idFor;

    @FXML
    public void AjoutInscriptions(ActionEvent event) {
        if (event.getSource() == btnAddInscription) {
            String nom = txtNomm.getText();
            String prenom = txtPrenom.getText();
            String email = txtEmail.getText();
            String telephone = txtTelephone.getText();

            if (nom.isEmpty() || prenom.isEmpty() || email.isEmpty() || telephone.isEmpty() || idFor == 0) {
                showAlert(Alert.AlertType.WARNING, "Information manquante", "Vous devez remplir tous les champs.");
            } else if (!isValidEmail(email)) {
                showAlert(Alert.AlertType.ERROR, "Email invalide", "Veuillez saisir une adresse email valide.");
            } else if (!isValidPhone(telephone)) {
                showAlert(Alert.AlertType.ERROR, "Téléphone invalide", "Le numéro de téléphone doit contenir exactement 8 chiffres.");
            } else {
                addinscription();
                showAlert(Alert.AlertType.CONFIRMATION, "Ajouté avec succès", "Votre Inscription a été ajoutée avec succès.");
                clearFieldInscription();
            }
        }

        if (event.getSource() == btnClearInscription) {
            clearFieldInscription();
        }
    }

    @FXML
    void clearFieldInscription() {
        txtNomm.clear();
        txtPrenom.clear();
        txtTelephone.clear();
        txtEmail.clear();
    }

    private void addinscription() {
        String nom = txtNomm.getText();
        String prenom = txtPrenom.getText();
        String email = txtEmail.getText();
        String telephone = txtTelephone.getText();

        InscriptionFormation i = new InscriptionFormation(this.idFor, nom, prenom, email, telephone);
        ServiceInscriptionFormation si = new ServiceInscriptionFormation();
        si.ajouter(i);
    }

    private boolean isValidEmail(String email) {
        // Expression régulière pour valider le format email
        String emailRegex = "^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+$";
        return email.matches(emailRegex);
    }

    private boolean isValidPhone(String phone) {
        // Doit contenir exactement 8 chiffres
        return phone.matches("\\d{8}");
    }

    private void showAlert(Alert.AlertType type, String title, String message) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }

    public void setIdFor(int idFor) {
        this.idFor = idFor;
        System.out.println("Received idFor: " + idFor); // Pour le débogage
    }

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        // Initialisation si besoin
    }
}
