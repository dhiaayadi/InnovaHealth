package controller;

import javafx.fxml.FXML;
import javafx.scene.control.Pagination;
import javafx.scene.image.ImageView;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.GridPane;
import javafx.scene.layout.HBox;

public class homeFrontController {

    @FXML
    private AnchorPane listFormationFront;

    @FXML
    private ImageView background;

    @FXML
    private HBox hbox;

    @FXML
    private HBox vbox;

    @FXML
    private GridPane grid;

    @FXML
    private Pagination pag;

    @FXML
    public void initialize() {
        // Initialization logic can be added here
        // For example, setting up pagination or loading data into the grid
    }
}