package controller;

import entities.Categorie;
import entities.InscriptionFormation;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import services.ServiceCategorie;
import services.ServiceInscriptionFormation;

import java.io.IOException;
import java.net.URL;
import java.util.List;
import java.util.ResourceBundle;
import java.util.logging.Level;
import java.util.logging.Logger;

public class listFormationInscritBackController implements Initializable {

    @FXML
    private AnchorPane listFormationInscritBackPane;

    @FXML
    private VBox vBox;



    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        try {
            ServiceInscriptionFormation sif = new ServiceInscriptionFormation();
            List<InscriptionFormation> inscrips = sif.Show();

            for(int i=0;i<inscrips.size();i++) {
                FXMLLoader fxmlLoader = new FXMLLoader();
                fxmlLoader.setLocation(getClass().getResource("/gui/itemInscritBack.fxml"));
                try {
                    AnchorPane anchorPane = fxmlLoader.load();
                    HBox hBox = (HBox) anchorPane.getChildren().get(0);
                    itemInscritBackController itemController = fxmlLoader.getController();
                    itemController.setData(inscrips.get(i));
                    vBox.getChildren().add(hBox);
                } catch (IOException ex) {
                    Logger.getLogger(itemInscritBackController.class.getName()).log(Level.SEVERE, null, ex);
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
    }
}
