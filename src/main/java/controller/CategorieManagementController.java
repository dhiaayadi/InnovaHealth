package controller;

import entities.Categorie;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.control.*;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import services.ServiceCategorie;

import java.io.IOException;
import java.net.URL;
import java.util.List;
import java.util.Optional;
import java.util.ResourceBundle;
import java.util.logging.Level;
import java.util.logging.Logger;

public class CategorieManagementController implements Initializable {

    @FXML private TextArea txtDescription;
    @FXML private TextField txtTitre;
    @FXML private Button btnAddCategorie;
    @FXML private Button btnClearCategorie;
    @FXML private VBox vBox;

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        loadCategoriesList();
    }

    public void loadCategoriesList() {
        try {
            ServiceCategorie sc = new ServiceCategorie();
            List<Categorie> categories = sc.Show();

            vBox.getChildren().clear(); // Clear existing items

            for (Categorie categorie : categories) {
                FXMLLoader fxmlLoader = new FXMLLoader();
                fxmlLoader.setLocation(getClass().getResource("/gui/itemCategorie.fxml"));
                try {
                    AnchorPane anchorPane = fxmlLoader.load();
                    HBox hBox = (HBox) anchorPane.getChildren().get(0);
                    itemCategorieController itemController = fxmlLoader.getController();
                    itemController.setCategorieManagementController(this);
                    itemController.setData(categorie);
                    vBox.getChildren().add(hBox);
                } catch (IOException ex) {
                    Logger.getLogger(itemCategorieController.class.getName()).log(Level.SEVERE, null, ex);
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
    }

    @FXML
    void AjoutCategorie(ActionEvent event) {
        if (txtTitre.getText().isEmpty() || txtDescription.getText().isEmpty()) {
            showAlert(Alert.AlertType.WARNING, "Information manquante",
                    "Vous devez remplir tous les détails concernant votre Catégorie.");
        } else {
            boolean success = addCategorie();
            if (success) {
                showAlert(Alert.AlertType.CONFIRMATION, "Ajouté avec succès",
                        "Votre Catégorie a été ajoutée avec succès.");
                clearFieldCategorie();
                loadCategoriesList(); // Refresh the list
            }
        }
    }

    @FXML
    void clearFieldCategorie() {
        txtTitre.clear();
        txtDescription.clear();
    }

    private boolean addCategorie() {
        try {
            String titre = txtTitre.getText();
            String description = txtDescription.getText();

            Categorie categ = new Categorie(titre, description);
            ServiceCategorie sc = new ServiceCategorie();
            sc.ajouter(categ);
            return true;
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur",
                    "Une erreur est survenue lors de l'ajout de la catégorie.");
            return false;
        }
    }

    private void showAlert(Alert.AlertType type, String title, String message) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }

    public void setPrimaryStage(Stage primaryStage) {
    }
}