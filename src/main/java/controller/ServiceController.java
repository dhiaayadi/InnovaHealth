package controller;

import entite.Service;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.HBox;
import javafx.stage.FileChooser;
import javafx.stage.Stage;
import service.ServiceService;

import java.io.File;
import java.io.IOException;
import java.sql.Date;
import java.time.LocalDate;
import java.util.HashSet;
import java.util.List;
import java.util.Set;

public class ServiceController {

    @FXML private TextField nomField;
    @FXML private TextArea contentArea;
    @FXML private DatePicker createdPicker;
    @FXML private ComboBox<String> categorieCombo;
    @FXML private CheckBox dispoDomicileCheck;
    @FXML private Spinner<Integer> dureeSpinner;
    @FXML private TextField prixField;
    @FXML private TextField imageField;
    @FXML private Label errorLabel;
    @FXML private TableView<Service> serviceTable;
    @FXML private TableColumn<Service, String> imageColumn;
    @FXML private TableColumn<Service, Void> actionColumn;
    @FXML private Button servicesBtn;
    @FXML private Button rendezVousBtn;
    @FXML private Button dashboardBtn;
    @FXML private Button homeBtn;

    private final ServiceService serviceService = new ServiceService();
    private Stage stage;
    private Service selectedService;

    @FXML
    public void initialize() {
        try {
            setupUIComponents();
            chargerCategories();
            chargerServices();
            setupButtonActions();
        } catch (Exception e) {
            showError("Erreur d'initialisation: " + e.getMessage());
            e.printStackTrace();
        }
    }

    private void setupUIComponents() {
        dureeSpinner.setValueFactory(new SpinnerValueFactory.IntegerSpinnerValueFactory(15, 240, 60, 15));
        categorieCombo.setEditable(true);
        createdPicker.setValue(LocalDate.now());
        setupImageColumn();
        setupActionColumn();
    }

    private void setupButtonActions() {
        rendezVousBtn.setOnAction(this::handleRendezVousButton);
    }

    private void setupImageColumn() {
        imageColumn.setCellFactory(column -> new TableCell<>() {
            private final ImageView imageView = new ImageView();

            @Override
            protected void updateItem(String imagePath, boolean empty) {
                super.updateItem(imagePath, empty);
                if (empty || imagePath == null || imagePath.isEmpty()) {
                    setGraphic(null);
                } else {
                    try {
                        Image image = new Image(new File(imagePath).toURI().toString(), 50, 50, true, true);
                        imageView.setImage(image);
                        setGraphic(imageView);
                    } catch (Exception e) {
                        setGraphic(new Label("Image introuvable"));
                    }
                }
            }
        });
        imageColumn.setCellValueFactory(new PropertyValueFactory<>("image"));
    }

    private void setupActionColumn() {
        actionColumn.setCellFactory(column -> new TableCell<>() {
            private final Button modifyButton = new Button("Modifier");
            private final Button deleteButton = new Button("Supprimer");

            {
                modifyButton.setStyle("-fx-background-color: #4CAF50; -fx-text-fill: white;");
                deleteButton.setStyle("-fx-background-color: #f44336; -fx-text-fill: white;");

                modifyButton.setOnAction(event -> {
                    Service service = getTableView().getItems().get(getIndex());
                    handleModify(service);
                });

                deleteButton.setOnAction(event -> {
                    Service service = getTableView().getItems().get(getIndex());
                    handleDelete(service);
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                if (empty) {
                    setGraphic(null);
                } else {
                    HBox buttons = new HBox(10, modifyButton, deleteButton);
                    setGraphic(buttons);
                }
            }
        });
    }

    private void chargerCategories() {
        try {
            List<Service> services = serviceService.readAll();
            Set<String> categoriesUniques = new HashSet<>();

            for (Service service : services) {
                if (service.getCategorie() != null && !service.getCategorie().isEmpty()) {
                    categoriesUniques.add(service.getCategorie());
                }
            }

            categorieCombo.getItems().setAll(categoriesUniques);
        } catch (Exception e) {
            showError("Erreur lors du chargement des catégories");
            e.printStackTrace();
        }
    }

    private void chargerServices() {
        try {
            List<Service> services = serviceService.readAll();
            ObservableList<Service> serviceList = FXCollections.observableArrayList(services);
            serviceTable.setItems(serviceList);
        } catch (Exception e) {
            showError("Erreur lors du chargement des services");
            e.printStackTrace();
        }
    }

    @FXML
    private void handleSave(ActionEvent event) {
        if (!validerFormulaire()) return;

        try {
            Service service = selectedService == null ? new Service() : selectedService;
            populateServiceData(service);

            if (selectedService == null) {
                serviceService.create(service);
                showSuccess("Service ajouté avec succès !");
            } else {
                serviceService.update(service);
                showSuccess("Service modifié avec succès !");
                selectedService = null;
            }

            updateCategories(service.getCategorie());
            clearForm();
            chargerServices();
        } catch (Exception e) {
            showError("Erreur lors de l'opération: " + e.getMessage());
            e.printStackTrace();
        }
    }

    private void populateServiceData(Service service) {
        service.setNom(nomField.getText().trim());
        service.setContent(contentArea.getText().trim());
        service.setCreated(Date.valueOf(createdPicker.getValue()));
        service.setCategorie(categorieCombo.getValue());
        service.setDispoDomicile(dispoDomicileCheck.isSelected());
        service.setDuree(dureeSpinner.getValue());
        service.setPrix(Integer.parseInt(prixField.getText()));
        service.setImage(imageField.getText().trim());
    }

    private void updateCategories(String newCategory) {
        if (newCategory != null && !newCategory.isEmpty() &&
                !categorieCombo.getItems().contains(newCategory)) {
            categorieCombo.getItems().add(newCategory);
        }
    }

    private void handleModify(Service service) {
        selectedService = service;
        nomField.setText(service.getNom());
        contentArea.setText(service.getContent());
        createdPicker.setValue(service.getCreated().toLocalDate());
        categorieCombo.setValue(service.getCategorie());
        dispoDomicileCheck.setSelected(service.isDispoDomicile());
        dureeSpinner.getValueFactory().setValue(service.getDuree());
        prixField.setText(String.valueOf(service.getPrix()));
        imageField.setText(service.getImage());
    }

    private void handleDelete(Service service) {
        Alert confirm = new Alert(Alert.AlertType.CONFIRMATION);
        confirm.setTitle("Confirmation de suppression");
        confirm.setHeaderText("Supprimer le service");
        confirm.setContentText("Êtes-vous sûr de vouloir supprimer le service " + service.getNom() + " ?");

        if (confirm.showAndWait().get() == ButtonType.OK) {
            try {
                serviceService.delete(service);
                showSuccess("Service supprimé avec succès !");
                chargerServices();
            } catch (Exception e) {
                showError("Erreur lors de la suppression: " + e.getMessage());
                e.printStackTrace();
            }
        }
    }

    @FXML
    private void handleChooseImage(ActionEvent event) {
        FileChooser fileChooser = new FileChooser();
        fileChooser.setTitle("Choisir une image");
        fileChooser.getExtensionFilters().addAll(
                new FileChooser.ExtensionFilter("Images", ".png", ".jpg", "*.jpeg")
        );
        File selectedFile = fileChooser.showOpenDialog(stage);
        if (selectedFile != null) {
            imageField.setText(selectedFile.getAbsolutePath());
        }
    }

    @FXML
    private void handleRendezVousButton(ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/RendezVousList.fxml"));
            Parent root = loader.load();

            // Obtenir la scène actuelle
            Stage currentStage = (Stage) rendezVousBtn.getScene().getWindow();

            // Créer une nouvelle scène
            Scene scene = new Scene(root);
            currentStage.setScene(scene);
            currentStage.setTitle("Liste des Rendez-Vous");
            currentStage.show();

        } catch (IOException e) {
            showAlert("Erreur de navigation", "Impossible d'ouvrir l'interface des rendez-vous:\n" + e.getMessage());
            e.printStackTrace();
        }
    }

    @FXML
    private void handleServicesButton(ActionEvent event) {
        // Déjà sur la vue des services
    }

    private void showAlert(String title, String message) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }

    private boolean validerFormulaire() {
        errorLabel.setText("");

        if (nomField.getText().trim().isEmpty()) {
            showError("Le nom du service est obligatoire");
            return false;
        }
        if (contentArea.getText().trim().isEmpty()) {
            showError("Le contenu est obligatoire");
            return false;
        }
        if (categorieCombo.getValue() == null || categorieCombo.getValue().isEmpty()) {
            showError("La catégorie est obligatoire");
            return false;
        }
        try {
            Integer.parseInt(prixField.getText());
        } catch (NumberFormatException e) {
            showError("Le prix doit être un nombre entier valide");
            return false;
        }
        if (imageField.getText().trim().isEmpty()) {
            showError("L'image est obligatoire");
            return false;
        }

        return true;
    }

    @FXML
    private void handleAnnuler(ActionEvent event) {
        clearForm();
        selectedService = null;
    }

    private void clearForm() {
        nomField.clear();
        contentArea.clear();
        createdPicker.setValue(LocalDate.now());
        categorieCombo.setValue(null);
        dispoDomicileCheck.setSelected(false);
        dureeSpinner.getValueFactory().setValue(60);
        prixField.clear();
        imageField.clear();
        errorLabel.setText("");
    }

    private void showError(String message) {
        errorLabel.setStyle("-fx-text-fill: red;");
        errorLabel.setText(message);
    }

    private void showSuccess(String message) {
        errorLabel.setStyle("-fx-text-fill: green;");
        errorLabel.setText(message);
    }

    public void setStage(Stage stage) {
        this.stage = stage;
    }

    public void setPrimaryStage(Stage primaryStage) {
    }
}