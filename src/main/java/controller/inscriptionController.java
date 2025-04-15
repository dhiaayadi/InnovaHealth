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

    @FXML
    public void AjoutInscriptions(ActionEvent event) {
        //check if not empty
        if(event.getSource() == btnAddInscription){
            if (txtNomm.getText().isEmpty() || txtPrenom.getText().isEmpty()
                    || txtEmail.getText().isEmpty() || txtTelephone.getText().isEmpty()
                    || idFor == 0)
            {
                Alert alert = new Alert(Alert.AlertType.WARNING);
                alert.setTitle("Information manquante");
                alert.setHeaderText(null);
                alert.setContentText("Vous devez remplir tous les détails concernant votre Inscription.");
                Optional<ButtonType> option = alert.showAndWait();

            } else {
                addinscription();
                Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
                alert.setTitle("Ajouté avec succès");
                alert.setHeaderText(null);
                alert.setContentText("Votre Inscription a été ajoutée avec succès.");
                Optional<ButtonType> option = alert.showAndWait();

                clearFieldInscription();
            }
        }
        if(event.getSource() == btnClearInscription){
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

    private int idFor;

    public void setIdFor(int idFor) {
        this.idFor = idFor;
        System.out.println("Received idFor: " + idFor); // Debugging purpose
    }

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {

    }

    private void addinscription() {
        // From Formulaire
        String nom = txtNomm.getText();
        String prenom = txtPrenom.getText();
        String email = txtEmail.getText();
        String telephone = txtTelephone.getText();

        InscriptionFormation i = new InscriptionFormation (
                    this.idFor,nom,prenom,email,telephone);

        ServiceInscriptionFormation si = new ServiceInscriptionFormation();
        si.ajouter(i);
    }
}
