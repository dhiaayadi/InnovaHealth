package tn.esprit.controllers.DossierMedicale;

import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.collections.transformation.FilteredList;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Node;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.input.KeyCombination;
import javafx.scene.layout.*;
import javafx.stage.Stage;
import tn.esprit.entities.DossierMedicale;
import tn.esprit.services.DossierMedicaleService;

import java.io.IOException;
import java.util.List;
import java.util.function.Predicate;

public class IndexDossierMedicaleController {
    private final DossierMedicaleService dossierService = new DossierMedicaleService();
    private final ObservableList<DossierMedicale> dossierList = FXCollections.observableArrayList();
    private final FilteredList<DossierMedicale> filteredList = new FilteredList<>(dossierList); // Use FilteredList
    private int currentPage = 0;
    private static final int ITEMS_PER_PAGE = 6;

    @FXML private GridPane dossiersGrid;
    @FXML private Pagination pagination;
    @FXML private TextField searchField;
    @FXML private ComboBox<String> bloodGroupFilter;
    @FXML private Button addBtn;
    @FXML private Button resetFiltersBtn;

    @FXML
    public void initialize() {
        initializeBloodGroupFilter();
        loadDossiers();
        setupSearchListener();
        setupBloodGroupFilterListener();
        setupPaginationListener();
        addBtn.setOnAction(this::goToAdd);
        resetFiltersBtn.setOnAction(e -> resetFilters());
    }

    private void initializeBloodGroupFilter() {
        bloodGroupFilter.getItems().addAll(
                "Tous",
                "A+", "A-",
                "B+", "B-",
                "AB+", "AB-",
                "O+", "O-"
        );
        bloodGroupFilter.setValue("Tous");
    }

    private void loadDossiers() {
        List<DossierMedicale> dossiers = dossierService.getAll();
        dossierList.clear();
        dossierList.addAll(dossiers);
        refreshList();
    }

    private void refreshList() {
        int totalPages = (int) Math.ceil((double) filteredList.size() / ITEMS_PER_PAGE);
        pagination.setPageCount(totalPages == 0 ? 1 : totalPages);
        updateDossierList(currentPage);
    }

    private void updateDossierList(int page) {
        dossiersGrid.getChildren().clear();

        int start = page * ITEMS_PER_PAGE;
        int end = Math.min(start + ITEMS_PER_PAGE, filteredList.size());

        int row = 0;
        int col = 0;

        for (int i = start; i < end; i++) {
            DossierMedicale dossier = filteredList.get(i);
            VBox card = createDossierCard(dossier);
            dossiersGrid.add(card, col, row);

            col++;
            if (col >= 3) {
                col = 0;
                row++;
            }
        }
    }

    private VBox createDossierCard(DossierMedicale dossier) {
        VBox card = new VBox(10);
        card.setStyle("-fx-background-color: white; -fx-padding: 15; -fx-border-radius: 5; -fx-border-color: #ddd;");

        Label idLabel = new Label("Dossier #" + dossier.getId());
         idLabel.setStyle("-fx-font-weight: bold; -fx-text-fill: black;");

        Label dateLabel = new Label("Date: " + dossier.getDatecreation());
        dateLabel.setStyle("-fx-font-weight: bold; -fx-text-fill: black;");

        Label bloodLabel = new Label("Groupe sanguin: " + dossier.getGroupe_sanguin());
        bloodLabel.setStyle("-fx-font-weight: bold; -fx-text-fill: black;");

        HBox buttonBox = new HBox(10);
        buttonBox.setStyle("-fx-alignment: center;");

        Button detailBtn = new Button("Détails");
        detailBtn.setStyle("-fx-background-color: #4CAF50; -fx-text-fill: white;");
        detailBtn.setOnAction(e -> showDossierDetails(dossier));

        Button editBtn = new Button("Modifier");
        editBtn.setStyle("-fx-background-color: #2196F3; -fx-text-fill: white;");
        editBtn.setOnAction(e -> goToEdit(dossier));

        Button deleteBtn = new Button("Supprimer");
        deleteBtn.setStyle("-fx-background-color: #f44336; -fx-text-fill: white;");
        deleteBtn.setOnAction(e -> handleDelete(dossier));

        buttonBox.getChildren().addAll(detailBtn, editBtn, deleteBtn);
        card.getChildren().addAll(idLabel, dateLabel, bloodLabel, buttonBox);

        return card;
    }

    private void showDossierDetails(DossierMedicale dossier) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/DossierMedicale/ShowDossierMedicale.fxml"));
            Parent root = loader.load();

            ShowDossierMedicaleController controller = loader.getController();
            controller.setDossier(dossier);

            Stage stage = new Stage();
            stage.setScene(new Scene(root));
            stage.setTitle("Détails du dossier médical");
            stage.setFullScreen(true);
            stage.setFullScreenExitHint("Press ESC to exit full screen");
            stage.setFullScreenExitKeyCombination(KeyCombination.NO_MATCH);
            stage.show();
        } catch (IOException e) {
            showAlert("Erreur", "Impossible d'ouvrir les détails", Alert.AlertType.ERROR);
        }
    }

    private void goToEdit(DossierMedicale dossier) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/DossierMedicale/EditDossierMedicale.fxml"));
            Parent root = loader.load();

            EditDossierMedicaleController controller = loader.getController();
            controller.setDossierData(dossier);

            Stage stage = new Stage();
            stage.setScene(new Scene(root));
            stage.setTitle("Modifier le dossier");
            stage.setFullScreen(true);
            stage.setFullScreenExitHint("Press ESC to exit full screen");
            stage.setFullScreenExitKeyCombination(KeyCombination.NO_MATCH);
            stage.showAndWait();

            loadDossiers();
        } catch (IOException e) {
            showAlert("Erreur", "Impossible d'ouvrir l'éditeur", Alert.AlertType.ERROR);
        }
    }

    private void handleDelete(DossierMedicale dossier) {
        Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
        alert.setTitle("Confirmation");
        alert.setHeaderText("Supprimer le dossier #" + dossier.getId());
        alert.setContentText("Êtes-vous sûr de vouloir supprimer ce dossier?");

        alert.showAndWait().ifPresent(response -> {
            if (response == ButtonType.OK) {
                dossierService.delete(dossier.getId());
                loadDossiers();
            }
        });
    }

    private void setupSearchListener() {
        searchField.textProperty().addListener((obs, oldVal, newVal) -> {
            updateFilters();
        });
    }

    private void setupBloodGroupFilterListener() {
        bloodGroupFilter.valueProperty().addListener((obs, oldVal, newVal) -> {
            updateFilters();
        });
    }

    private void updateFilters() {
        Predicate<DossierMedicale> searchPredicate = dossier ->
                searchField.getText() == null || searchField.getText().isEmpty() ||
                        String.valueOf(dossier.getId()).contains(searchField.getText().toLowerCase()) ||
                        dossier.getDatecreation().toString().toLowerCase().contains(searchField.getText().toLowerCase()) ||
                        dossier.getGroupe_sanguin().toLowerCase().contains(searchField.getText().toLowerCase());

        Predicate<DossierMedicale> bloodGroupPredicate = dossier ->
                bloodGroupFilter.getValue() == null ||
                        bloodGroupFilter.getValue().equals("Tous") ||
                        dossier.getGroupe_sanguin().equals(bloodGroupFilter.getValue());

        filteredList.setPredicate(searchPredicate.and(bloodGroupPredicate));
        currentPage = 0;
        pagination.setCurrentPageIndex(0);
        refreshList();
    }

    private void resetFilters() {
        searchField.clear();
        bloodGroupFilter.setValue("Tous");
        updateFilters();
    }

    private void setupPaginationListener() {
        pagination.currentPageIndexProperty().addListener((obs, oldVal, newVal) -> {
            currentPage = newVal.intValue();
            updateDossierList(currentPage);
        });
    }

    @FXML
    private void goToAdd(ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/DossierMedicale/AddDossierMedicale.fxml"));
            Parent root = loader.load();

            Stage stage = new Stage();
            stage.setScene(new Scene(root));
            stage.setTitle("Nouveau dossier médical");
            stage.setFullScreen(true);
            stage.setFullScreenExitHint("Press ESC to exit full screen");
            stage.setFullScreenExitKeyCombination(KeyCombination.NO_MATCH);
            stage.showAndWait();

            loadDossiers();
        } catch (IOException e) {
            showAlert("Erreur", "Impossible d'ouvrir le formulaire d'ajout", Alert.AlertType.ERROR);
        }
    }

    private void showAlert(String title, String message, Alert.AlertType type) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }

    @FXML
    private void goToReclamations(ActionEvent event) throws IOException {
        Parent root = FXMLLoader.load(getClass().getResource("/Reclamation/indexReclamation.fxml"));
        Stage currentStage = (Stage) ((Node) event.getSource()).getScene().getWindow();
        currentStage.setScene(new Scene(root));
        currentStage.setTitle("Dossiers Médicaux");
    }
    @FXML
    private void goToDossiers(ActionEvent event) throws IOException {
        Parent root = FXMLLoader.load(getClass().getResource("/DossierMedicale/indexDossierMedicale.fxml"));
        Stage currentStage = (Stage) ((Node) event.getSource()).getScene().getWindow();
        currentStage.setScene(new Scene(root));
        currentStage.setTitle("Dossiers Médicaux");
    }
}
