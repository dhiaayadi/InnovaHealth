package controller;

import entities.User;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.control.Button;
import javafx.scene.layout.AnchorPane;
import javafx.stage.Stage;

import java.io.IOException;
import java.net.URL;
import java.util.ResourceBundle;

public class gestionFormationController implements Initializable {

    @FXML
    private Button btnAddFormation;

    @FXML
    private Button btnListFormation;

    @FXML
    private AnchorPane gestionFormationPane;
    private User currentUser;


    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {

    }

    @FXML
    void goToPages(ActionEvent event) throws IOException {

    }

    public void setUser(User currentUser) {
        this.currentUser = currentUser;
    }

    public void setPrimaryStage(Stage primaryStage) {
    }
}
