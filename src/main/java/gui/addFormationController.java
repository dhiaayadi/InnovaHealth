package gui;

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
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardCopyOption;
import java.time.Instant;
import java.time.LocalDate;
import java.time.ZoneId;
import java.util.*;

public class addFormationController implements Initializable {

    @FXML
    private AnchorPane addFormationPane;

    @FXML
    private Button btnAddFormation;

    @FXML
    private Button btnClearFormation;

    @FXML
    private Button btnUpload;

    @FXML
    private ImageView imageInput;

    @FXML
    private ComboBox<String> txtCateg;

    @FXML
    private DatePicker txtDateDebut;

    @FXML
    private DatePicker txtDateFin;

    @FXML
    private TextArea txtDescription;

    @FXML
    private TextField txtLieu;

    @FXML
    private TextField txtPrix;

    @FXML
    private TextField txtTitre;



    ServiceCategorie sc = new ServiceCategorie();
    List<Categorie> categs = sc.Show();
    private int idCateg=-1;

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        Map<String, Integer> valuesMap = new HashMap<>();
        for(Categorie c : categs){
            txtCateg.getItems().add(c.getNom());
            valuesMap.put(c.getNom(),c.getId());
        }

        txtCateg.setOnAction(event ->{
            String SelectedOption = null;
            SelectedOption = txtCateg.getValue();
            int SelectedValue = 0;
            SelectedValue = valuesMap.get(SelectedOption);
            idCateg = SelectedValue;
        });
    }


    private File selectedImageFile;
    private String imageName = null ;

    @FXML
    void ajouterImage(ActionEvent event) throws IOException {
        FileChooser fileChooser = new FileChooser();
        fileChooser.setTitle("Choisir une image");
        fileChooser.getExtensionFilters().addAll(new FileChooser.ExtensionFilter("Images", "*.png", "*.jpg", "*.jpeg", "*.gif"));
        selectedImageFile = fileChooser.showOpenDialog(imageInput.getScene().getWindow());
        if (selectedImageFile != null) {
            Image image = new Image(selectedImageFile.toURI().toString());
            imageInput.setImage(image);

            // Générer un nom de fichier unique pour l'image
            String uniqueID = UUID.randomUUID().toString();
            String extension = selectedImageFile.getName().substring(selectedImageFile.getName().lastIndexOf("."));
            imageName = uniqueID + extension;

            Path destination = Paths.get(System.getProperty("user.dir"), "src", "main", "java", "uploads", imageName);
            Files.copy(selectedImageFile.toPath(), destination, StandardCopyOption.REPLACE_EXISTING);

        }
    }

    @FXML
    void AjoutFormation(ActionEvent event) {
        //check if not empty
        if(event.getSource() == btnAddFormation){
            if (txtTitre.getText().isEmpty() || txtLieu.getText().isEmpty() || txtDescription.getText().isEmpty()
                    || txtPrix.getText().isEmpty() || imageName == null || idCateg == -1)
            {
                Alert alert = new Alert(Alert.AlertType.WARNING);
                alert.setTitle("Information manquante");
                alert.setHeaderText(null);
                alert.setContentText("Vous devez remplir tous les détails concernant votre Formation.");
                Optional<ButtonType> option = alert.showAndWait();

            } else {
                ajouterFormation();
                Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
                alert.setTitle("Ajouté avec succès");
                alert.setHeaderText(null);
                alert.setContentText("Votre Formation a été ajoutée avec succès.");
                Optional<ButtonType> option = alert.showAndWait();

                clearFieldFormation();
            }
        }
        if(event.getSource() == btnClearFormation){
            clearFieldFormation();
        }
    }

    @FXML
    void clearFieldFormation() {
        txtCateg.getItems().clear();
        txtTitre.clear();
        txtDescription.clear();
        txtDateDebut.getEditor().clear();
        txtDateFin.getEditor().clear();
        txtPrix.clear();
        txtLieu.clear();
        imageInput.setImage(null);
    }


    private void ajouterFormation() {
        // From Formulaire
        int categorie_id = idCateg;
        String titre = txtTitre.getText();
        String description = txtDescription.getText();
        Date date_debut = null;
        try {
            LocalDate localDate = txtDateDebut.getValue();
            if (localDate != null) {
                Instant instant = Instant.from(localDate.atStartOfDay(ZoneId.systemDefault()));
                date_debut = Date.from(instant);
            }
        }catch (Exception e) {
            e.printStackTrace();
        }
        Date date_fin = null;
        try {
            LocalDate localDate = txtDateFin.getValue();
            if (localDate != null) {
                Instant instant = Instant.from(localDate.atStartOfDay(ZoneId.systemDefault()));
                date_fin = Date.from(instant);
            }
        }catch (Exception e) {
            e.printStackTrace();
        }
        String lieu = txtLieu.getText();
        int prix = Integer.parseInt(txtPrix.getText());
        String image = imageName;


        Formation formation = new Formation(
                categorie_id, titre, description, date_debut, date_fin, lieu, prix, image);
        ServiceFormation sf = new ServiceFormation();
        sf.ajouter(formation);
    }
}
