package controller;

import entite.RendezVous;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.layout.HBox;
import javafx.stage.Stage;
import service.RendezVousService;

import java.io.IOException;
import java.sql.Timestamp;

public class RendezVousListController {

    @FXML private TableView<RendezVous> rendezVousTable;
    @FXML private TableColumn<RendezVous, Integer> idColumn;
    @FXML private TableColumn<RendezVous, Integer> servicesIdColumn;
    @FXML private TableColumn<RendezVous, String> nomClientColumn;
    @FXML private TableColumn<RendezVous, String> titleColumn;
    @FXML private TableColumn<RendezVous, String> lieuColumn;
    @FXML private TableColumn<RendezVous, String> adresseColumn;
    @FXML private TableColumn<RendezVous, Timestamp> startColumn;
    @FXML private TableColumn<RendezVous, Timestamp> endColumn;
    @FXML private TableColumn<RendezVous, String> telephoneColumn;
    @FXML private TableColumn<RendezVous, Void> actionColumn;

    @FXML private Button servicesBtn;

    private final RendezVousService rendezVousService = new RendezVousService();

    @FXML
    public void initialize() {
        setupTableColumns();
        loadRendezVousData();
    }

    private void setupTableColumns() {
        idColumn.setCellValueFactory(new PropertyValueFactory<>("id"));
        servicesIdColumn.setCellValueFactory(new PropertyValueFactory<>("servicesId"));
        nomClientColumn.setCellValueFactory(new PropertyValueFactory<>("nomClient"));
        titleColumn.setCellValueFactory(new PropertyValueFactory<>("title"));
        lieuColumn.setCellValueFactory(new PropertyValueFactory<>("lieu"));
        adresseColumn.setCellValueFactory(new PropertyValueFactory<>("adresse"));
        startColumn.setCellValueFactory(new PropertyValueFactory<>("start"));
        endColumn.setCellValueFactory(new PropertyValueFactory<>("end"));
        telephoneColumn.setCellValueFactory(new PropertyValueFactory<>("telephone"));

        // Configuration du bouton de suppression seulement
        setupActionColumn();
    }

    private void setupActionColumn() {
        actionColumn.setCellFactory(param -> new TableCell<>() {
            private final Button deleteBtn = new Button("Supprimer");

            {
                // Style CSS pour le bouton Supprimer
                deleteBtn.getStyleClass().add("delete-btn");

                deleteBtn.setOnAction(event -> {
                    RendezVous rv = getTableView().getItems().get(getIndex());
                    handleDeleteRendezVous(rv);
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                if (empty) {
                    setGraphic(null);
                } else {
                    setGraphic(deleteBtn);
                }
            }
        });
    }

    private void loadRendezVousData() {
        ObservableList<RendezVous> rendezVousList = FXCollections.observableArrayList(
                rendezVousService.readAll()
        );
        rendezVousTable.setItems(rendezVousList);
    }

    private void handleDeleteRendezVous(RendezVous rv) {
        Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
        alert.setTitle("Confirmation de suppression");
        alert.setHeaderText(null);
        alert.setContentText("Êtes-vous sûr de vouloir supprimer ce rendez-vous?");

        alert.showAndWait().ifPresent(response -> {
            if (response == ButtonType.OK) {
                if (rendezVousService.delete(rv)) {
                    loadRendezVousData();
                    showAlert("Succès", "Rendez-vous supprimé avec succès");
                } else {
                    showAlert("Erreur", "Échec de la suppression du rendez-vous");
                }
            }
        });
    }

    @FXML
    private void handleServicesButton() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/service.fxml"));
            Parent root = loader.load();

            Stage currentStage = (Stage) servicesBtn.getScene().getWindow();
            Scene scene = new Scene(root);
            currentStage.setScene(scene);
            currentStage.setTitle("Gestion des Services");
            currentStage.show();
        } catch (IOException e) {
            showAlert("Erreur", "Impossible d'ouvrir l'interface des services");
            e.printStackTrace();
        }
    }

    private void showAlert(String title, String message) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}

