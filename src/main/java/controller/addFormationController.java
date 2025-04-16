package controller;

import entities.Categorie;
import entities.Formation;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.Initializable;
import javafx.scene.control.*;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.AnchorPane;
import javafx.stage.FileChooser;
import services.ServiceCategorie;
import services.ServiceFormation;

import java.io.File;
import java.io.IOException;
import java.net.URL;
import java.nio.file.*;
import java.time.LocalDate;
import java.time.ZoneId;
import java.util.*;

public class addFormationController implements Initializable {

    @FXML private AnchorPane addFormationPane;
    @FXML private Button btnAddFormation;
    @FXML private Button btnClearFormation;
    @FXML private Button btnUpload;
    @FXML private ImageView imageInput;
    @FXML private ComboBox<String> txtCateg;
    @FXML private DatePicker txtDateDebut;
    @FXML private DatePicker txtDateFin;
    @FXML private TextArea txtDescription;
    @FXML private TextField txtLieu;
    @FXML private TextField txtPrix;
    @FXML private TextField txtTitre;

    private final ServiceCategorie sc = new ServiceCategorie();
    private final List<Categorie> categs = sc.Show();
    private int idCateg = -1;
    private File selectedImageFile;
    private String imageName = null;

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        Map<String, Integer> valuesMap = new HashMap<>();
        for (Categorie c : categs) {
            txtCateg.getItems().add(c.getNom());
            valuesMap.put(c.getNom(), c.getId());
        }

        txtCateg.setOnAction(event -> {
            String selectedOption = txtCateg.getValue();
            idCateg = valuesMap.get(selectedOption);
        });
    }

    @FXML
    void ajouterImage(ActionEvent event) throws IOException {
        FileChooser fileChooser = new FileChooser();
        fileChooser.setTitle("Choisir une image");
        fileChooser.getExtensionFilters().addAll(
                new FileChooser.ExtensionFilter("Images", "*.png", "*.jpg", "*.jpeg", "*.gif")
        );
        selectedImageFile = fileChooser.showOpenDialog(imageInput.getScene().getWindow());

        if (selectedImageFile != null) {
            Image image = new Image(selectedImageFile.toURI().toString());
            imageInput.setImage(image);

            String uniqueID = UUID.randomUUID().toString();
            String extension = selectedImageFile.getName().substring(selectedImageFile.getName().lastIndexOf("."));
            imageName = uniqueID + extension;

            Path destination = Paths.get(System.getProperty("user.dir"), "src", "main", "java", "uploads", imageName);
            Files.copy(selectedImageFile.toPath(), destination, StandardCopyOption.REPLACE_EXISTING);
        }
    }

    @FXML
    void AjoutFormation(ActionEvent event) {
        if (event.getSource() == btnAddFormation) {
            if (txtTitre.getText().isEmpty() || txtLieu.getText().isEmpty() || txtDescription.getText().isEmpty()
                    || txtPrix.getText().isEmpty() || imageName == null || idCateg == -1) {
                showAlert(Alert.AlertType.WARNING, "Information manquante", "Vous devez remplir tous les champs.");
            } else {
                boolean success = ajouterFormation();
                if (success) {
                    showAlert(Alert.AlertType.INFORMATION, "Succès", "Votre Formation a été ajoutée avec succès !");
                    clearFieldFormation();
                }
            }
        }

        if (event.getSource() == btnClearFormation) {
            clearFieldFormation();
        }
    }

    @FXML
    void clearFieldFormation() {
        txtTitre.clear();
        txtDescription.clear();
        txtDateDebut.setValue(null);
        txtDateFin.setValue(null);
        txtPrix.clear();
        txtLieu.clear();
        imageInput.setImage(null);
        idCateg = -1;
        imageName = null;
    }

    private boolean ajouterFormation() {
        try {
            int categorie_id = idCateg;
            String titre = txtTitre.getText();
            String description = txtDescription.getText();
            LocalDate localDateDebut = txtDateDebut.getValue();
            LocalDate localDateFin = txtDateFin.getValue();

            if (localDateDebut == null || localDateFin == null) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Veuillez remplir les deux dates.");
                return false;
            }

            if (localDateDebut.isBefore(LocalDate.now())) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "La date de début ne peut pas être antérieure à aujourd'hui.");
                return false;
            }

            if (!localDateFin.isAfter(localDateDebut)) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "La date de fin doit être postérieure à la date de début.");
                return false;
            }

            int prix;
            try {
                prix = Integer.parseInt(txtPrix.getText());
                if (prix <= 0) {
                    showAlert(Alert.AlertType.ERROR, "Erreur de saisie", "Le prix doit être un entier strictement positif.");
                    return false;
                }
            } catch (NumberFormatException e) {
                showAlert(Alert.AlertType.ERROR, "Erreur de saisie", "Veuillez entrer un prix valide (entier positif).");
                return false;
            }

            Date date_debut = Date.from(localDateDebut.atStartOfDay(ZoneId.systemDefault()).toInstant());
            Date date_fin = Date.from(localDateFin.atStartOfDay(ZoneId.systemDefault()).toInstant());
            String lieu = txtLieu.getText();
            String image = imageName;

            Formation formation = new Formation(
                    categorie_id, titre, description, date_debut, date_fin, lieu, prix, image);
            ServiceFormation sf = new ServiceFormation();
            sf.ajouter(formation);

            return true;
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Une erreur est survenue lors de l'ajout.");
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
}
