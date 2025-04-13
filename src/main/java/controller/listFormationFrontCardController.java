package controller;

import entities.Formation;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.Initializable;
import javafx.scene.control.Label;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import services.ServiceCategorie;

import java.net.URL;
import java.sql.SQLException;
import java.util.ResourceBundle;

public class listFormationFrontCardController implements Initializable {
    @FXML
    private Label labelDateDebut;

    @FXML
    private ImageView labelImg;

    @FXML
    private Label labelLieu;

    @FXML
    private Label labelPrix;

    @FXML
    private Label labelTitre;

    private static int id;

    public int getId(){
        return this.id;
    }

    ServiceCategorie sc = new ServiceCategorie();

    Formation form;
    public void setData (Formation form){
        this.form = form;
        labelTitre.setText(form.getTitre());
        labelDateDebut.setText(String.valueOf(form.getDate_debut()));
        labelLieu.setText(form.getLieu());
        labelPrix.setText(String.valueOf(form.getPrix()));
        labelImg.setImage(new Image("file:/Users/elatebourbi/Desktop/projetpi_gestionformation/src/main/java/uploads/"+form.getImage()));
        this.id=form.getId();
    }


    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {

    }


    @FXML
    void open_ajouterInscription(ActionEvent event) {

    }
}
