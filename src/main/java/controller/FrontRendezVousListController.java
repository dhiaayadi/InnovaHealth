package controller;

import entite.RendezVous;
import entite.Service;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.stage.Stage;
import service.RendezVousService;
import service.ServiceService;

import java.io.IOException;
import java.util.List;

public class FrontRendezVousListController {

    @FXML private TableView<RendezVous> tableView;
    @FXML private TableColumn<RendezVous, String> nomCol;
    @FXML private TableColumn<RendezVous, String> titreCol;
    @FXML private TableColumn<RendezVous, String> lieuCol;
    @FXML private TableColumn<RendezVous, String> adresseCol;
    @FXML private TableColumn<RendezVous, String> telCol;
    @FXML private TableColumn<RendezVous, Void> editColumn;
    @FXML private TableColumn<RendezVous, Void> deleteColumn;

    private final RendezVousService rendezVousService = new RendezVousService();
    private final ServiceService serviceService = new ServiceService();

    @FXML
    public void initialize() {
        nomCol.setCellValueFactory(new PropertyValueFactory<>("nomClient"));
        titreCol.setCellValueFactory(new PropertyValueFactory<>("title"));
        lieuCol.setCellValueFactory(new PropertyValueFactory<>("lieu"));
        adresseCol.setCellValueFactory(new PropertyValueFactory<>("adresse"));
        telCol.setCellValueFactory(new PropertyValueFactory<>("telephone"));

        addButtonToTable();
        loadRendezVous();
    }

    @FXML
    private void goHome() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/home.fxml"));
            Scene scene = new Scene(loader.load());
            Stage stage = (Stage) tableView.getScene().getWindow();
            stage.setScene(scene);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void goToFormRendezVous() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Scene scene = new Scene(loader.load());
            Stage stage = (Stage) tableView.getScene().getWindow();
            stage.setScene(scene);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void handleOffresButtonAction() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/ListOffres.fxml"));
            Scene scene = new Scene(loader.load());
            Stage stage = (Stage) tableView.getScene().getWindow();
            stage.setScene(scene);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    @FXML
    private void handleServices() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FrontRendez.fxml"));
            Scene scene = new Scene(loader.load());
            Stage stage = (Stage) tableView.getScene().getWindow();
            stage.setScene(scene);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    private void loadRendezVous() {
        List<RendezVous> list = rendezVousService.readAll();
        ObservableList<RendezVous> observableList = FXCollections.observableArrayList(list);
        tableView.setItems(observableList);
    }

    private void addButtonToTable() {
        // ✅ Bouton Modifier
        editColumn.setCellFactory(param -> new TableCell<>() {
            private final Button editBtn = new Button("Modifier");

            {
                editBtn.setOnAction(event -> {
                    RendezVous rv = getTableView().getItems().get(getIndex());
                    try {
                        FXMLLoader loader = new FXMLLoader(getClass().getResource("/FrontModifierRendezVous.fxml"));
                        Parent root = loader.load();

                        FrontModifierRendezVousController controller = loader.getController();

                        // charger aussi l'objet service (optionnel si utilisé dans le formulaire)
                        Service service = serviceService.readById(rv.getServicesId());
                        rv.setService(service);

                        controller.setRendezVous(rv);

                        // Lors de la fermeture => recharger
                        Stage stage = new Stage();
                        stage.setScene(new Scene(root));
                        stage.setTitle("Modifier Rendez-vous");
                        stage.setOnHidden(e -> loadRendezVous());
                        stage.show();
                    } catch (IOException e) {
                        e.printStackTrace();
                    }
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                if (empty) {
                    setGraphic(null);
                } else {
                    setGraphic(editBtn);
                }
            }
        });

        // ✅ Bouton Supprimer
        deleteColumn.setCellFactory(param -> new TableCell<>() {
            private final Button deleteBtn = new Button("Supprimer");

            {
                deleteBtn.setOnAction(event -> {
                    RendezVous rv = getTableView().getItems().get(getIndex());
                    Alert alert = new Alert(Alert.AlertType.CONFIRMATION, "Voulez-vous vraiment supprimer ce rendez-vous ?", ButtonType.YES, ButtonType.NO);
                    alert.showAndWait();
                    if (alert.getResult() == ButtonType.YES) {
                        rendezVousService.delete(rv);
                        loadRendezVous();  // Recharger après suppression
                    }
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
}
