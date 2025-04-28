package controller;

import entite.Service;
import javafx.beans.binding.BooleanBinding;
import javafx.beans.property.BooleanProperty;
import javafx.beans.property.SimpleBooleanProperty;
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
import java.util.regex.Pattern;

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
    @FXML private Label nomErrorLabel;
    @FXML private Label contentErrorLabel;
    @FXML private Label categorieErrorLabel;
    @FXML private Label prixErrorLabel;
    @FXML private Label imageErrorLabel;
    @FXML private TableView<Service> serviceTable;
    @FXML private TableColumn<Service, String> imageColumn;
    @FXML private TableColumn<Service, Void> actionColumn;
    @FXML private Button servicesBtn;
    @FXML private Button rendezVousBtn;
    @FXML private Button dashboardBtn;
    @FXML private Button homeBtn;
    @FXML private Button enregistrerBtn; // Add this button in FXML with fx:id="enregistrerBtn"
    @FXML private Button annulerBtn; // Add this button in FXML with fx:id="annulerBtn"
    @FXML private Label formTitle; // Add this label in FXML with fx:id="formTitle"

    private final ServiceService serviceService = new ServiceService();
    private Stage stage;
    private Service selectedService;

    // Validation flags
    private final BooleanProperty nomValid = new SimpleBooleanProperty(false);
    private final BooleanProperty contentValid = new SimpleBooleanProperty(false);
    private final BooleanProperty categorieValid = new SimpleBooleanProperty(false);
    private final BooleanProperty prixValid = new SimpleBooleanProperty(false);
    private final BooleanProperty imageValid = new SimpleBooleanProperty(false);

    // Regex for alphabetic characters (including accented characters and spaces)
    private final Pattern alphabeticPattern = Pattern.compile("^[\\p{L}\\s]*$");

    @FXML
    public void initialize() {
        try {
            setupUIComponents();
            chargerCategories();
            chargerServices();
            setupButtonActions();
            setupRealTimeValidation();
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
        initializeErrorLabels();

        // Initialize form title
        if (formTitle != null) {
            formTitle.setText("AJOUTER UN SERVICE");
        }
        // Initially hide modifier and cancel buttons
        if (enregistrerBtn != null) enregistrerBtn.setVisible(true);
        if (annulerBtn != null) annulerBtn.setVisible(false);
    }

    private void initializeErrorLabels() {
        if (nomErrorLabel != null) nomErrorLabel.setStyle("-fx-text-fill: red;");
        if (contentErrorLabel != null) contentErrorLabel.setStyle("-fx-text-fill: red;");
        if (categorieErrorLabel != null) categorieErrorLabel.setStyle("-fx-text-fill: red;");
        if (prixErrorLabel != null) prixErrorLabel.setStyle("-fx-text-fill: red;");
        if (imageErrorLabel != null) imageErrorLabel.setStyle("-fx-text-fill: red;");
        clearErrorLabels();
    }

    private void setupRealTimeValidation() {
        // Nom validation
        nomField.textProperty().addListener((obs, oldValue, newValue) -> {
            String nom = newValue == null ? "" : newValue.trim();
            if (nom.isEmpty()) {
                if (nomErrorLabel != null) {
                    nomErrorLabel.setText("Le nom est obligatoire");
                    nomErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                nomValid.set(false);
            } else if (nom.length() > 100) {
                if (nomErrorLabel != null) {
                    nomErrorLabel.setText("Maximum 100 caractères");
                    nomErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                nomValid.set(false);
            } else if (!alphabeticPattern.matcher(nom).matches()) {
                if (nomErrorLabel != null) {
                    nomErrorLabel.setText("Caractères alphabétiques uniquement");
                    nomErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                nomValid.set(false);
            } else {
                if (nomErrorLabel != null) {
                    nomErrorLabel.setText("");
                    nomErrorLabel.setStyle("-fx-text-fill: red;");
                }
                nomValid.set(true);
            }
            validateAllFields();
        });

        // Content validation
        contentArea.textProperty().addListener((obs, oldValue, newValue) -> {
            String content = newValue == null ? "" : newValue.trim();
            if (content.isEmpty()) {
                if (contentErrorLabel != null) {
                    contentErrorLabel.setText("Le contenu est obligatoire");
                    contentErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                contentValid.set(false);
            } else if (content.length() > 500) {
                if (contentErrorLabel != null) {
                    contentErrorLabel.setText("Maximum 500 caractères");
                    contentErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                contentValid.set(false);
            } else if (!alphabeticPattern.matcher(content).matches()) {
                if (contentErrorLabel != null) {
                    contentErrorLabel.setText("Caractères alphabétiques uniquement");
                    contentErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                contentValid.set(false);
            } else {
                if (contentErrorLabel != null) {
                    contentErrorLabel.setText("");
                    contentErrorLabel.setStyle("-fx-text-fill: red;");
                }
                contentValid.set(true);
            }
            validateAllFields();
        });

        // Categorie validation
        categorieCombo.valueProperty().addListener((obs, oldValue, newValue) -> {
            if (newValue == null || newValue.isEmpty()) {
                if (categorieErrorLabel != null) {
                    categorieErrorLabel.setText("La catégorie est obligatoire");
                    categorieErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                categorieValid.set(false);
            } else {
                if (categorieErrorLabel != null) {
                    categorieErrorLabel.setText("");
                    categorieErrorLabel.setStyle("-fx-text-fill: red;");
                }
                categorieValid.set(true);
            }
            validateAllFields();
        });

        // Prix validation
        prixField.textProperty().addListener((obs, oldValue, newValue) -> {
            String prixText = newValue == null ? "" : newValue.trim();
            if (prixText.isEmpty()) {
                if (prixErrorLabel != null) {
                    prixErrorLabel.setText("Le prix est obligatoire");
                    prixErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                prixValid.set(false);
            } else {
                try {
                    int prix = Integer.parseInt(prixText);
                    if (prix <= 0) {
                        if (prixErrorLabel != null) {
                            prixErrorLabel.setText("Le prix doit être positif");
                            prixErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                        }
                        prixValid.set(false);
                    } else {
                        if (prixErrorLabel != null) {
                            prixErrorLabel.setText("");
                            prixErrorLabel.setStyle("-fx-text-fill: red;");
                        }
                        prixValid.set(true);
                    }
                } catch (NumberFormatException e) {
                    if (prixErrorLabel != null) {
                        prixErrorLabel.setText("Nombre invalide");
                        prixErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                    }
                    prixValid.set(false);
                }
            }
            validateAllFields();
        });

        // Image validation
        imageField.textProperty().addListener((obs, oldValue, newValue) -> {
            String imagePath = newValue == null ? "" : newValue.trim();
            if (imagePath.isEmpty()) {
                if (imageErrorLabel != null) {
                    imageErrorLabel.setText("L'image est obligatoire");
                    imageErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                }
                imageValid.set(false);
            } else {
                File imageFile = new File(imagePath);
                if (!imageFile.exists() || !imageFile.isFile()) {
                    if (imageErrorLabel != null) {
                        imageErrorLabel.setText("Chemin invalide");
                        imageErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                    }
                    imageValid.set(false);
                } else {
                    String lowerCasePath = imagePath.toLowerCase();
                    if (!lowerCasePath.endsWith(".png") && !lowerCasePath.endsWith(".jpg") && !lowerCasePath.endsWith(".jpeg")) {
                        if (imageErrorLabel != null) {
                            imageErrorLabel.setText("Format PNG, JPG ou JPEG requis");
                            imageErrorLabel.setStyle("-fx-text-fill: red; -fx-border-color: red; -fx-border-width: 1px;");
                        }
                        imageValid.set(false);
                    } else {
                        if (imageErrorLabel != null) {
                            imageErrorLabel.setText("");
                            imageErrorLabel.setStyle("-fx-text-fill: red;");
                        }
                        imageValid.set(true);
                    }
                }
            }
            validateAllFields();
        });

        // Disable Enregistrer button unless all fields are valid
        BooleanBinding allFieldsValid = nomValid.and(contentValid).and(categorieValid).and(prixValid).and(imageValid);
        if (enregistrerBtn != null) {
            enregistrerBtn.disableProperty().bind(allFieldsValid.not());
        }
    }

    private void validateAllFields() {
        // Trigger validation for all fields to ensure button state is correct
        String nom = nomField.getText();
        nomField.setText(nom);
        String content = contentArea.getText();
        contentArea.setText(content);
        String prix = prixField.getText();
        prixField.setText(prix);
        String image = imageField.getText();
        imageField.setText(image);
        // Categorie is handled by valueProperty listener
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
        // Since the Enregistrer button is disabled unless all fields are valid, we can proceed directly
        try {
            Service service = selectedService == null ? new Service() : selectedService;
            populateServiceData(service);

            if (selectedService == null) {
                serviceService.create(service);
                showSuccess("Service ajouté avec succès !");
            } else {
                serviceService.update(service);
                showSuccess("Service modifié avec succès !");
            }

            updateCategories(service.getCategorie());
            reinitialiserInterface();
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

        if (formTitle != null) formTitle.setText("MODIFIER LE SERVICE");
        if (enregistrerBtn != null) enregistrerBtn.setVisible(true);
        if (annulerBtn != null) annulerBtn.setVisible(true);

        validateAllFields();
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
                new FileChooser.ExtensionFilter("Images", "*.png", "*.jpg", "*.jpeg")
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

            Stage currentStage = (Stage) rendezVousBtn.getScene().getWindow();
            Scene scene = new Scene(root);
            currentStage.setScene(scene);
            currentStage.setTitle("Liste des Rendez-Vous");
            currentStage.show();

        } catch (IOException e) {
            showError("Impossible d'ouvrir l'interface des rendez-vous: " + e.getMessage());
            e.printStackTrace();
        }
    }

    @FXML
    private void handleServicesButton(ActionEvent event) {
        // Déjà sur la vue des services
    }

    @FXML
    private void handleAnnuler(ActionEvent event) {
        reinitialiserInterface();
    }

    @FXML
    private void handleStatistiques() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/statistiques.fxml"));
            Parent root = loader.load();
            dashboardBtn.getScene().setRoot(root);
        } catch (Exception e) {
            e.printStackTrace();
        }
    }


    private void reinitialiserInterface() {
        nomField.clear();
        contentArea.clear();
        createdPicker.setValue(LocalDate.now());
        categorieCombo.setValue(null);
        dispoDomicileCheck.setSelected(false);
        dureeSpinner.getValueFactory().setValue(60);
        prixField.clear();
        imageField.clear();

        if (nomErrorLabel != null) nomErrorLabel.setText("");
        if (contentErrorLabel != null) contentErrorLabel.setText("");
        if (categorieErrorLabel != null) categorieErrorLabel.setText("");
        if (prixErrorLabel != null) prixErrorLabel.setText("");
        if (imageErrorLabel != null) imageErrorLabel.setText("");
        if (errorLabel != null) errorLabel.setText("");

        selectedService = null;
        if (formTitle != null) formTitle.setText("AJOUTER UN SERVICE");
        if (enregistrerBtn != null) enregistrerBtn.setVisible(true);
        if (annulerBtn != null) annulerBtn.setVisible(false);

        validateAllFields();
    }

    private void clearErrorLabels() {
        if (nomErrorLabel != null) {
            nomErrorLabel.setText("");
            nomErrorLabel.setStyle("-fx-text-fill: red;");
        }
        if (contentErrorLabel != null) {
            contentErrorLabel.setText("");
            contentErrorLabel.setStyle("-fx-text-fill: red;");
        }
        if (categorieErrorLabel != null) {
            categorieErrorLabel.setText("");
            categorieErrorLabel.setStyle("-fx-text-fill: red;");
        }
        if (prixErrorLabel != null) {
            prixErrorLabel.setText("");
            prixErrorLabel.setStyle("-fx-text-fill: red;");
        }
        if (imageErrorLabel != null) {
            imageErrorLabel.setText("");
            imageErrorLabel.setStyle("-fx-text-fill: red;");
        }
        if (errorLabel != null) {
            errorLabel.setText("");
        }
    }

    private void showError(String message) {
        if (errorLabel != null) {
            errorLabel.setStyle("-fx-text-fill: red;");
            errorLabel.setText(message);
        }
    }

    private void showSuccess(String message) {
        if (errorLabel != null) {
            errorLabel.setStyle("-fx-text-fill: green;");
            errorLabel.setText(message);
        }
    }

    public void setStage(Stage stage) {
        this.stage = stage;
    }

    public void setPrimaryStage(Stage primaryStage) {
        this.stage = primaryStage;
    }
}

