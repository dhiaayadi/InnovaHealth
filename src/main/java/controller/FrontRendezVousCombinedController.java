package controller;

import entite.RendezVous;
import entite.Service;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.layout.VBox;
import javafx.scene.Node;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.stage.Stage;
import service.RendezVousService;
import service.ServiceService;

import java.io.IOException;
import java.time.format.DateTimeFormatter;
import java.util.List;

public class FrontRendezVousCombinedController {

    @FXML private VBox formContainer;

    @FXML private TableView<RendezVous> tableView;
    @FXML private TableColumn<RendezVous, String> nomCol;
    @FXML private TableColumn<RendezVous, String> titreCol;
    @FXML private TableColumn<RendezVous, String> lieuCol;
    @FXML private TableColumn<RendezVous, String> adresseCol;
    @FXML private TableColumn<RendezVous, String> telCol;
    @FXML private TableColumn<RendezVous, String> startCol;
    @FXML private TableColumn<RendezVous, String> endCol;
    @FXML private TableColumn<RendezVous, Void> editColumn;
    @FXML private TableColumn<RendezVous, Void> deleteColumn;

    private final RendezVousService rendezVousService = new RendezVousService();
    private final ServiceService serviceService = new ServiceService();

    private FormRendezVousController formController;

    @FXML
    public void initialize() {
        setupTable();
        loadForm();
        loadRendezVous();
    }

    private void setupTable() {
        nomCol.setCellValueFactory(new PropertyValueFactory<>("nomClient"));
        titreCol.setCellValueFactory(new PropertyValueFactory<>("title"));
        lieuCol.setCellValueFactory(new PropertyValueFactory<>("lieu"));
        adresseCol.setCellValueFactory(new PropertyValueFactory<>("adresse"));
        telCol.setCellValueFactory(new PropertyValueFactory<>("telephone"));

        // Formatage des dates/heures
        DateTimeFormatter formatter = DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm");
        startCol.setCellValueFactory(data ->
                javafx.beans.binding.Bindings.createStringBinding(() ->
                        data.getValue().getStart().toLocalDateTime().format(formatter)
                )
        );
        endCol.setCellValueFactory(data ->
                javafx.beans.binding.Bindings.createStringBinding(() ->
                        data.getValue().getEnd().toLocalDateTime().format(formatter)
                )
        );

        addButtonsToTable();
    }

    private void loadForm() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FormRendezVous.fxml"));
            Node formNode = loader.load();
            formController = loader.getController();
            formController.setOnFormSubmitted(this::loadRendezVous); // 🔁 Recharger la liste automatiquement
            formContainer.getChildren().add(formNode);
        } catch (IOException e) {
            e.printStackTrace();
        }
    }

    private void loadRendezVous() {
        List<RendezVous> list = rendezVousService.readAll();
        ObservableList<RendezVous> observableList = FXCollections.observableArrayList(list);
        tableView.setItems(observableList);
    }

    private void addButtonsToTable() {
        // ✅ Modifier
        editColumn.setCellFactory(param -> new TableCell<>() {
            private final Button btn = new Button("Modifier");

            {
                btn.setOnAction(event -> {
                    RendezVous rv = getTableView().getItems().get(getIndex());
                    Service service = serviceService.readById(rv.getServicesId());
                    rv.setService(service);
                    formController.loadRendezVousForEdit(rv);
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                setGraphic(empty ? null : btn);
            }
        });

        // ✅ Supprimer
        deleteColumn.setCellFactory(param -> new TableCell<>() {
            private final Button btn = new Button("Supprimer");

            {
                btn.setOnAction(event -> {
                    RendezVous rv = getTableView().getItems().get(getIndex());
                    Alert alert = new Alert(Alert.AlertType.CONFIRMATION, "Supprimer ce rendez-vous ?", ButtonType.YES, ButtonType.NO);
                    alert.showAndWait();
                    if (alert.getResult() == ButtonType.YES) {
                        rendezVousService.delete(rv);
                        loadRendezVous();
                    }
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                setGraphic(empty ? null : btn);
            }
        });
    }
}
