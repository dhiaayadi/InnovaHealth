package gui;

import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.Initializable;
import javafx.scene.control.Button;
import javafx.scene.layout.AnchorPane;

import java.net.URL;
import java.util.ResourceBundle;


public class gestionCategorieController implements Initializable {

    @FXML
    private Button btnAddCategorie;

    @FXML
    private Button btnListCategorie;

    @FXML
    private AnchorPane gestionCategoriePane;


    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {

    }

    @FXML
    void goToPages(ActionEvent event) {

    }
}
