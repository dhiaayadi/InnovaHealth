package tn.esprit.controllers.DossierMedicale;

import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.stage.FileChooser;
import javafx.stage.Stage;
import tn.esprit.entities.DossierMedicale;
import tn.esprit.services.DossierMedicaleService;

import java.io.File;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardCopyOption;
import java.time.LocalDate;

public class AddDossierMedicaleController {

    @FXML private DatePicker dateField;
    @FXML private ComboBox<String> bloodGroupField;
    @FXML private ImageView patientImageView;
    @FXML private Button browseBtn;
    @FXML private Label imageNameLabel;
    @FXML private TextArea allergiesField;
    @FXML private TextArea antecedentsField;
    @FXML private TextArea traitementsField;
    @FXML private TextArea notesField;
    @FXML private Button saveBtn;
    @FXML private Button cancelBtn;

    private File selectedImageFile;
    private final DossierMedicaleService dossierService = new DossierMedicaleService();
    private static final String IMAGE_UPLOAD_DIR = "src/main/resources/images/";

    @FXML
    public void initialize() {
        dateField.setValue(LocalDate.now());
        setupBloodGroupComboBox();

        browseBtn.setOnAction(e -> handleBrowseImage());
        saveBtn.setOnAction(event -> handleSave());
        cancelBtn.setOnAction(event -> handleCancel());
    }

    private void setupBloodGroupComboBox() {
        bloodGroupField.getItems().addAll(
                "A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"
        );
    }

    private void handleBrowseImage() {
        FileChooser fileChooser = new FileChooser();
        fileChooser.setTitle("Choisir une image du patient");
        fileChooser.getExtensionFilters().addAll(
                new FileChooser.ExtensionFilter("Images", "*.png", "*.jpg", "*.jpeg", "*.gif")
        );

        selectedImageFile = fileChooser.showOpenDialog(null);
        if (selectedImageFile != null) {
            try {
                // Load and display the image preview
                Image image = new Image(selectedImageFile.toURI().toString());
                patientImageView.setImage(image);
                imageNameLabel.setText(selectedImageFile.getName());
            } catch (Exception e) {
                showAlert("Erreur", "Impossible de charger l'image: " + e.getMessage(), Alert.AlertType.ERROR);
            }
        }
    }

    private void handleSave() {
        try {
            // Vérification des champs obligatoires
            if (dateField.getValue() == null) {
                showAlert("Erreur", "La date de création est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            if (bloodGroupField.getValue() == null || bloodGroupField.getValue().isEmpty()) {
                showAlert("Erreur", "Le groupe sanguin est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            if (allergiesField.getText() == null || allergiesField.getText().trim().isEmpty()) {
                showAlert("Erreur", "Le champ allergies est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            if (antecedentsField.getText() == null || antecedentsField.getText().trim().isEmpty()) {
                showAlert("Erreur", "Le champ antécédents médicaux est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            if (traitementsField.getText() == null || traitementsField.getText().trim().isEmpty()) {
                showAlert("Erreur", "Le champ traitements actuels est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            if (notesField.getText() == null || notesField.getText().trim().isEmpty()) {
                showAlert("Erreur", "Le champ notes est obligatoire", Alert.AlertType.ERROR);
                return;
            }

            // Gestion de l'image
            String savedImageName = null;
            if (selectedImageFile != null) {
                try {
                    savedImageName = saveUploadedImage(selectedImageFile);
                } catch (IOException e) {
                    showAlert("Erreur", "Échec de l'enregistrement de l'image: " + e.getMessage(), Alert.AlertType.ERROR);
                    return;
                }
            }

            // Création et sauvegarde du dossier
            DossierMedicale dossier = new DossierMedicale();
            dossier.setDatecreation(dateField.getValue());
            dossier.setGroupe_sanguin(bloodGroupField.getValue());
            dossier.setImage(savedImageName); // Peut être null si aucune image
            dossier.setAllergies(allergiesField.getText().trim());
            dossier.setAntecedents_medecaux(antecedentsField.getText().trim());
            dossier.setTraitements_actuels(traitementsField.getText().trim());
            dossier.setNotes(notesField.getText().trim());

            dossierService.add(dossier);

            showAlert("Succès", "Dossier médical créé avec succès", Alert.AlertType.INFORMATION);
            closeWindow();
        } catch (Exception e) {
            showAlert("Erreur", "Erreur lors de la création du dossier: " + e.getMessage(), Alert.AlertType.ERROR);
            e.printStackTrace();
        }
    }

    private String saveUploadedImage(File imageFile) throws IOException {
        // Create upload directory if it doesn't exist
        Path uploadDir = Paths.get(IMAGE_UPLOAD_DIR);
        if (!Files.exists(uploadDir)) {
            Files.createDirectories(uploadDir);
        }

        // Generate unique filename
        String fileName = System.currentTimeMillis() + "_" + imageFile.getName();
        Path destination = uploadDir.resolve(fileName);

        // Copy the file
        Files.copy(imageFile.toPath(), destination, StandardCopyOption.REPLACE_EXISTING);

        return fileName;
    }

    private void handleCancel() {
        closeWindow();
    }

    private void closeWindow() {
        Stage stage = (Stage) cancelBtn.getScene().getWindow();
        stage.close();
    }

    private void showAlert(String title, String message, Alert.AlertType type) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }
}