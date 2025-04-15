package controller;

import entities.Formation;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.geometry.Insets;
import javafx.geometry.Pos;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.control.Pagination;
import javafx.scene.image.ImageView;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.GridPane;
import javafx.scene.layout.HBox;
import javafx.stage.Stage;
import services.ServiceFormation;

import java.io.IOException;
import java.net.URL;
import java.util.List;
import java.util.ResourceBundle;
import java.util.logging.Level;
import java.util.logging.Logger;

public class listFormationFrontController implements Initializable {

    @FXML
    private ImageView background;

    @FXML
    private GridPane grid;

    @FXML
    private HBox hbox;

    @FXML
    private AnchorPane listFormationFront;

    @FXML
    private Pagination pag;

    @FXML
    private HBox vbox;


    @FXML
    private Button btnInscription;


    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        try {
            ServiceFormation sf = new ServiceFormation();
            List<Formation> forms = sf.Show();

            pag.setPageCount((int) Math.ceil(forms.size() / 3.0)); // Nombre total de pages
            pag.setPageFactory(pageIndex -> {
                HBox hbox = new HBox();
                hbox.setSpacing(10);
                hbox.setAlignment(Pos.CENTER);
                int itemsPerPage = 3;
                int page = pageIndex * itemsPerPage;

                for (int i = page; i < Math.min(page + itemsPerPage, forms.size()); i++) {
                    try {
                        // ✅ Chemin FXML corrigé
                        FXMLLoader fxmlLoader = new FXMLLoader(getClass().getResource("/gui/listFormationFrontCard.fxml"));
                        AnchorPane anchorPane = fxmlLoader.load();

                        anchorPane.getStyleClass().add("ct");
                        listFormationFrontCardController itemController = fxmlLoader.getController();
                        itemController.setData(forms.get(i));

                        hbox.getChildren().add(anchorPane);
                        HBox.setMargin(anchorPane, new Insets(10));

                    } catch (IOException ex) {
                        Logger.getLogger(listFormationFrontCardController.class.getName()).log(Level.SEVERE, null, ex);
                    }
                }

                return hbox;
            });

        } catch (Exception e) {
            e.printStackTrace();
        }
    }


    @FXML
    void open_ListInscriptions(ActionEvent event) throws IOException {
        Parent fxml= FXMLLoader.load(getClass().getResource("/gui/listFormationInscritFront.fxml"));
        Stage stage = new Stage();
        stage.setTitle("Liste des inscriptions");
        stage.setScene(new Scene(fxml));
        stage.showAndWait();
    }


}
