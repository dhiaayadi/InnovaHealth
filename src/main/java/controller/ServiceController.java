package controller;

import entite.Service;
import javafx.animation.FadeTransition;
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
import javafx.scene.layout.VBox;
import javafx.stage.FileChooser;
import javafx.stage.Stage;
import javafx.util.Duration;
import models.GrammarCheckResponse;
import service.GrammarCheckService;
import service.ServiceService;
import com.google.gson.Gson;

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
    @FXML private Button enregistrerBtn;
    @FXML private Button annulerBtn;
    @FXML private Label formTitle;
    @FXML
    private Button btnStatistiques;
    @FXML private VBox navButtonsContainer;
    private boolean navVisible = true;




    private final ServiceService serviceService = new ServiceService();
    private final GrammarCheckService grammarCheckService = new GrammarCheckService();
    private Stage stage;
    private Service selectedService;

    private final BooleanProperty nomValid = new SimpleBooleanProperty(false);
    private final BooleanProperty contentValid = new SimpleBooleanProperty(false);
    private final BooleanProperty categorieValid = new SimpleBooleanProperty(false);
    private final BooleanProperty prixValid = new SimpleBooleanProperty(false);
    private final BooleanProperty imageValid = new SimpleBooleanProperty(false);

    private final Pattern alphabeticPattern = Pattern.compile("^[\\p{L}\\s]*$");

    @FXML
    public void initialize() {
        try {
            toggleNavigation();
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

        if (formTitle != null) {
            formTitle.setText("AJOUTER UN SERVICE");
        }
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
                modifyButton.setOnAction(event -> handleModify(getTableView().getItems().get(getIndex())));
                deleteButton.setOnAction(event -> handleDelete(getTableView().getItems().get(getIndex())));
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
        try {
            // Correction grammaticale du contenu
            String originalContent = contentArea.getText().trim();
            if (!originalContent.isEmpty()) {
                String correctedContent = checkGrammarAndCorrect(originalContent);
                contentArea.setText(correctedContent);
            }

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
    @FXML
    private void handleAnnuler(ActionEvent event) {
        reinitialiserInterface(); // Réutilise ta méthode existante pour réinitialiser le formulaire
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

    private String checkGrammarAndCorrect(String text) {
        try {
            String jsonResponse = grammarCheckService.checkGrammar(text);
            Gson gson = new Gson();
            GrammarCheckResponse response = gson.fromJson(jsonResponse, GrammarCheckResponse.class);

            if (response != null && response.getErrors() != null) {
                String corrected = response.getErrors().getCorrection();
                String errorMsg = response.getErrors().getError();

                if (errorMsg != null && !errorMsg.isEmpty()) {
                    showGrammarSuggestions(errorMsg);
                }
                if (corrected != null && !corrected.isEmpty()) {
                    return corrected;
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
        return text;
    }

    private void showGrammarSuggestions(String suggestions) {
        Alert alert = new Alert(Alert.AlertType.INFORMATION);
        alert.setTitle("Suggestions de correction");
        alert.setHeaderText("Correction grammaticale détectée");
        alert.setContentText(suggestions);
        alert.showAndWait();
    }

    private void updateCategories(String newCategory) {
        if (newCategory != null && !newCategory.isEmpty() && !categorieCombo.getItems().contains(newCategory)) {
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
            currentStage.setScene(new Scene(root));
            currentStage.setTitle("Liste des Rendez-Vous");
            currentStage.show();

        } catch (IOException e) {
            showError("Impossible d'ouvrir l'interface des rendez-vous: " + e.getMessage());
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
        selectedService = null;
        if (formTitle != null) formTitle.setText("AJOUTER UN SERVICE");
        if (enregistrerBtn != null) enregistrerBtn.setVisible(true);
        if (annulerBtn != null) annulerBtn.setVisible(false);
        clearErrorLabels();
    }

    private void clearErrorLabels() {
        if (nomErrorLabel != null) nomErrorLabel.setText("");
        if (contentErrorLabel != null) contentErrorLabel.setText("");
        if (categorieErrorLabel != null) categorieErrorLabel.setText("");
        if (prixErrorLabel != null) prixErrorLabel.setText("");
        if (imageErrorLabel != null) imageErrorLabel.setText("");
        if (errorLabel != null) errorLabel.setText("");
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


    @FXML
    private void handleServicesButton(ActionEvent event) {
        // Déjà sur la vue des services, rien à faire
        System.out.println("Vue des services déjà active.");
    }

    private void setupRealTimeValidation() {
        // Nom
        nomField.textProperty().addListener((obs, oldVal, newVal) -> {
            if (newVal == null || newVal.trim().isEmpty()) {
                nomErrorLabel.setText("Le nom est obligatoire.");
                nomValid.set(false);
            } else if (newVal.trim().length() > 100) {
                nomErrorLabel.setText("Maximum 100 caractères.");
                nomValid.set(false);
            } else if (!alphabeticPattern.matcher(newVal.trim()).matches()) {
                nomErrorLabel.setText("Caractères alphabétiques uniquement.");
                nomValid.set(false);
            } else {
                nomErrorLabel.setText("");
                nomValid.set(true);
            }
        });

        // Content
        contentArea.textProperty().addListener((obs, oldVal, newVal) -> {
            if (newVal == null || newVal.trim().isEmpty()) {
                contentErrorLabel.setText("Le contenu est obligatoire.");
                contentValid.set(false);
            } else if (newVal.trim().length() > 500) {
                contentErrorLabel.setText("Maximum 500 caractères.");
                contentValid.set(false);
            } else if (!alphabeticPattern.matcher(newVal.trim()).matches()) {
                contentErrorLabel.setText("Caractères alphabétiques uniquement.");
                contentValid.set(false);
            } else {
                contentErrorLabel.setText("");
                contentValid.set(true);
            }
        });

        // Catégorie
        categorieCombo.valueProperty().addListener((obs, oldVal, newVal) -> {
            if (newVal == null || newVal.trim().isEmpty()) {
                categorieErrorLabel.setText("La catégorie est obligatoire.");
                categorieValid.set(false);
            } else {
                categorieErrorLabel.setText("");
                categorieValid.set(true);
            }
        });

        // Prix
        prixField.textProperty().addListener((obs, oldVal, newVal) -> {
            try {
                int val = Integer.parseInt(newVal.trim());
                if (val > 0) {
                    prixErrorLabel.setText("");
                    prixValid.set(true);
                } else {
                    prixErrorLabel.setText("Le prix doit être positif.");
                    prixValid.set(false);
                }
            } catch (NumberFormatException e) {
                prixErrorLabel.setText("Valeur numérique requise.");
                prixValid.set(false);
            }
        });

        // Image
        imageField.textProperty().addListener((obs, oldVal, newVal) -> {
            if (newVal == null || newVal.trim().isEmpty()) {
                imageErrorLabel.setText("L'image est obligatoire.");
                imageValid.set(false);
            } else {
                File f = new File(newVal.trim());
                if (!f.exists()) {
                    imageErrorLabel.setText("Image introuvable.");
                    imageValid.set(false);
                } else {
                    imageErrorLabel.setText("");
                    imageValid.set(true);
                }
            }
        });

        // Activer/Désactiver bouton enregistrer
        BooleanBinding allValid = nomValid.and(contentValid).and(categorieValid).and(prixValid).and(imageValid);
        enregistrerBtn.disableProperty().bind(allValid.not());
    }
    @FXML
    private void handleStatistiques(ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/statistiques.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) btnStatistiques.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Statistiques");
            stage.show();
        } catch (IOException e) {
            showError("Erreur lors de l'ouverture de l'interface statistiques : " + e.getMessage());
            e.printStackTrace();
        }
    }




    //fonction dans le controller
    @FXML
    private void toggleNavigation() {
        navVisible = !navVisible;

        FadeTransition fade = new FadeTransition(Duration.millis(300), navButtonsContainer);
        fade.setFromValue(navVisible ? 0 : 1);
        fade.setToValue(navVisible ? 1 : 0);

        navButtonsContainer.setDisable(!navVisible);
        fade.play();
    }


}
