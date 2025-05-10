package controller;


import entities.Categorie;
import entities.Formation;
import entities.Notification;
import entities.User;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Node;
import javafx.scene.control.*;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.input.MouseEvent;
import javafx.scene.layout.AnchorPane;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.stage.FileChooser;
import javafx.stage.Stage;
import services.ServiceCategorie;
import services.ServiceFormation;
import services.NotificationService;
import utils.MyDB;

import java.io.File;
import java.io.FileOutputStream;
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardCopyOption;
import java.net.URL;
import java.time.Instant;
import java.time.LocalDate;
import java.time.LocalDateTime;
import java.time.ZoneId;
import java.util.*;
import java.util.logging.Level;
import java.util.logging.Logger;

import com.itextpdf.text.BaseColor;
import com.itextpdf.text.Document;
import com.itextpdf.text.Element;
import com.itextpdf.text.Font;
import com.itextpdf.text.Paragraph;
import com.itextpdf.text.pdf.PdfPCell;
import com.itextpdf.text.pdf.PdfPTable;
import com.itextpdf.text.pdf.PdfWriter;

public class FormationManagementController implements Initializable {

    // Form fields
    @FXML private TextField txtPrix;
    @FXML private TextField txtTitre;
    @FXML private ComboBox<String> txtCateg;
    @FXML private DatePicker txtDateDebut;
    @FXML private DatePicker txtDateFin;
    @FXML private TextArea txtDescription;
    @FXML private TextField txtLieu;
    @FXML private ImageView imageInput;
    @FXML private Button btnAddFormation;
    @FXML private Button btnClearFormation;
    @FXML private Button btnUpload;

    // List fields
    @FXML private VBox vBox;
    @FXML private Button btnExportPDF;

    private final ServiceCategorie sc = new ServiceCategorie();
    private final List<Categorie> categs = sc.Show();
    private int idCateg = -1;
    private File selectedImageFile;
    private String imageName = null;

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        // Initialize category ComboBox
        Map<String, Integer> valuesMap = new HashMap<>();
        for (Categorie c : categs) {
            txtCateg.getItems().add(c.getNom());
            valuesMap.put(c.getNom(), c.getId());
        }

        txtCateg.setOnAction(event -> idCateg = valuesMap.get(txtCateg.getValue()));

        // Load formations list
        loadFormationsList();
    }

    public void loadFormationsList() {
        try {
            ServiceFormation sf = new ServiceFormation();
            List<Formation> formations = sf.Show();

            vBox.getChildren().clear(); // Clear existing items

            for (Formation formation : formations) {
                FXMLLoader fxmlLoader = new FXMLLoader();
                fxmlLoader.setLocation(getClass().getResource("/gui/itemFormation.fxml"));
                try {
                    AnchorPane anchorPane = fxmlLoader.load();
                    HBox hBox = (HBox) anchorPane.getChildren().get(0);
                    itemFormationController itemController = fxmlLoader.getController();
                    itemController.setFormationManagementController(this);
                    itemController.setData(formation);
                    vBox.getChildren().add(hBox);
                } catch (IOException ex) {
                    Logger.getLogger(itemFormationController.class.getName()).log(Level.SEVERE, null, ex);
                }
            }
        } catch (Exception e) {
            e.printStackTrace();
        }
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
        if (txtTitre.getText().isEmpty() || txtLieu.getText().isEmpty() || txtDescription.getText().isEmpty()
                || txtPrix.getText().isEmpty() || imageName == null || idCateg == -1) {
            showAlert(Alert.AlertType.WARNING, "Information manquante", "Vous devez remplir tous les champs.");
        } else {
            boolean success = ajouterFormation();
            if (success) {
                showAlert(Alert.AlertType.INFORMATION, "Succès", "Votre Formation a été ajoutée avec succès !");
                clearFieldFormation();
                loadFormationsList();
            }
        }
    }

    private boolean ajouterFormation() {
        try {
            String titre = txtTitre.getText();
            String description = txtDescription.getText();
            LocalDate localDateDebut = txtDateDebut.getValue();
            LocalDate localDateFin = txtDateFin.getValue();
            int prix = Integer.parseInt(txtPrix.getText());
            String lieu = txtLieu.getText();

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
            if (prix < 0) {
                showAlert(Alert.AlertType.ERROR, "Erreur", "Le prix ne peut pas être négatif.");
                return false;
            }

            Date dateDebut = Date.from(localDateDebut.atStartOfDay(ZoneId.systemDefault()).toInstant());
            Date dateFin = Date.from(localDateFin.atStartOfDay(ZoneId.systemDefault()).toInstant());
            Formation formation = new Formation(idCateg, titre, description, dateDebut, dateFin, lieu, prix, imageName);

            ServiceFormation sf = new ServiceFormation();
            sf.ajouter(formation);

            // Add notification
            NotificationService notificationService = new NotificationService();
            String message = "Une nouvelle formation a été ajoutée.";
            Date date = null;
            try {
                LocalDateTime localDateTime = LocalDateTime.now();
                if (localDateTime != null) {
                    Instant instant = localDateTime.atZone(ZoneId.systemDefault()).toInstant();
                    date = Date.from(instant);
                }
            } catch (Exception e) {
                e.printStackTrace();
            }
            boolean read = false;
            Notification notif = new Notification(message, date, read);
            notificationService.ajouter(notif);

            return true;
        } catch (NumberFormatException e) {
            showAlert(Alert.AlertType.ERROR, "Erreur de saisie", "Veuillez entrer un prix valide.");
            return false;
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Une erreur est survenue lors de l'ajout.");
            return false;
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

    @FXML
    void genererPDF(MouseEvent event) {
        FileChooser fileChooser = new FileChooser();
        fileChooser.setTitle("Enregistrer le fichier PDF");
        fileChooser.getExtensionFilters().add(new FileChooser.ExtensionFilter("Fichiers PDF", "*.pdf"));
        File selectedFile = fileChooser.showSaveDialog(((Node) event.getSource()).getScene().getWindow());

        if (selectedFile != null) {
            ServiceFormation fs = new ServiceFormation();
            ServiceCategorie cs = new ServiceCategorie();
            List<Formation> formationList = fs.Show();

            try {
                Document document = new Document();
                PdfWriter.getInstance(document, new FileOutputStream(selectedFile));
                document.open();

                Font fontDate = new Font(Font.FontFamily.TIMES_ROMAN, 18, Font.BOLD);
                BaseColor color = new BaseColor(52, 69, 158);
                fontDate.setColor(color);

                Paragraph tunis = new Paragraph("Ariana", fontDate);
                tunis.setIndentationLeft(455);
                tunis.setSpacingBefore(-30);
                document.add(tunis);

                LocalDate today = LocalDate.now();
                Paragraph date = new Paragraph(today.toString(), fontDate);
                date.setIndentationLeft(437);
                date.setSpacingBefore(1);
                document.add(date);

                Font font = new Font(Font.FontFamily.TIMES_ROMAN, 32, Font.BOLD);
                BaseColor titleColor = new BaseColor(52, 69, 158);
                font.setColor(titleColor);

                Paragraph title = new Paragraph("Liste des Formations", font);
                title.setAlignment(Element.ALIGN_CENTER);
                title.setSpacingBefore(50);
                title.setSpacingAfter(20);
                document.add(title);

                PdfPTable table = new PdfPTable(6);
                table.setWidthPercentage(100);
                table.setSpacingBefore(30f);
                table.setSpacingAfter(30f);

                Font hrFont = new Font(Font.FontFamily.TIMES_ROMAN, 16, Font.BOLD);
                BaseColor hrColor = new BaseColor(255, 255, 255);
                hrFont.setColor(hrColor);

                PdfPCell cell1 = new PdfPCell(new Paragraph("Catégorie", hrFont));
                BaseColor bgColor = new BaseColor(52, 69, 158);
                cell1.setBackgroundColor(bgColor);
                cell1.setBorderColor(titleColor);
                cell1.setPaddingTop(20);
                cell1.setPaddingBottom(20);
                cell1.setHorizontalAlignment(Element.ALIGN_CENTER);

                PdfPCell cell2 = new PdfPCell(new Paragraph("Titre", hrFont));
                cell2.setBackgroundColor(bgColor);
                cell2.setBorderColor(titleColor);
                cell2.setPaddingTop(20);
                cell2.setPaddingBottom(20);
                cell2.setHorizontalAlignment(Element.ALIGN_CENTER);

                PdfPCell cell3 = new PdfPCell(new Paragraph("Date Début", hrFont));
                cell3.setBackgroundColor(bgColor);
                cell3.setBorderColor(titleColor);
                cell3.setPaddingTop(20);
                cell3.setPaddingBottom(20);
                cell3.setHorizontalAlignment(Element.ALIGN_CENTER);

                PdfPCell cell4 = new PdfPCell(new Paragraph("Date Fin", hrFont));
                cell4.setBackgroundColor(bgColor);
                cell4.setBorderColor(titleColor);
                cell4.setPaddingTop(20);
                cell4.setPaddingBottom(20);
                cell4.setHorizontalAlignment(Element.ALIGN_CENTER);

                PdfPCell cell5 = new PdfPCell(new Paragraph("Lieu", hrFont));
                cell5.setBackgroundColor(bgColor);
                cell5.setBorderColor(titleColor);
                cell5.setPaddingTop(20);
                cell5.setPaddingBottom(20);
                cell5.setHorizontalAlignment(Element.ALIGN_CENTER);

                PdfPCell cell6 = new PdfPCell(new Paragraph("Prix", hrFont));
                cell6.setBackgroundColor(bgColor);
                cell6.setBorderColor(titleColor);
                cell6.setPaddingTop(20);
                cell6.setPaddingBottom(20);
                cell6.setHorizontalAlignment(Element.ALIGN_CENTER);

                table.addCell(cell1);
                table.addCell(cell2);
                table.addCell(cell3);
                table.addCell(cell4);
                table.addCell(cell5);
                table.addCell(cell6);

                Font hdFont = new Font(Font.FontFamily.TIMES_ROMAN, 14, Font.NORMAL);
                BaseColor hdColor = new BaseColor(255, 255, 255);
                hrFont.setColor(hdColor);

                for (Formation f : formationList) {
                    PdfPCell cellR1 = new PdfPCell(new Paragraph(cs.getById(f.getCategorie_id()).getNom(), hdFont));
                    cellR1.setBorderColor(titleColor);
                    cellR1.setPaddingTop(10);
                    cellR1.setPaddingBottom(10);
                    cellR1.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR1);

                    PdfPCell cellR2 = new PdfPCell(new Paragraph(f.getTitre(), hdFont));
                    cellR2.setBorderColor(titleColor);
                    cellR2.setPaddingTop(10);
                    cellR2.setPaddingBottom(10);
                    cellR2.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR2);

                    PdfPCell cellR3 = new PdfPCell(new Paragraph(String.valueOf(f.getDate_debut()), hdFont));
                    cellR3.setBorderColor(titleColor);
                    cellR3.setPaddingTop(10);
                    cellR3.setPaddingBottom(10);
                    cellR3.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR3);

                    PdfPCell cellR4 = new PdfPCell(new Paragraph(String.valueOf(f.getDate_fin()), hdFont));
                    cellR4.setBorderColor(titleColor);
                    cellR4.setPaddingTop(10);
                    cellR4.setPaddingBottom(10);
                    cellR4.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR4);

                    PdfPCell cellR5 = new PdfPCell(new Paragraph(String.valueOf(f.getLieu()), hdFont));
                    cellR5.setBorderColor(titleColor);
                    cellR5.setPaddingTop(10);
                    cellR5.setPaddingBottom(10);
                    cellR5.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR5);

                    PdfPCell cellR6 = new PdfPCell(new Paragraph(String.valueOf(f.getPrix()), hdFont));
                    cellR6.setBorderColor(titleColor);
                    cellR6.setPaddingTop(10);
                    cellR6.setPaddingBottom(10);
                    cellR6.setHorizontalAlignment(Element.ALIGN_CENTER);
                    table.addCell(cellR6);
                }

                table.setSpacingBefore(20);
                document.add(table);
                document.close();

                showAlert(Alert.AlertType.INFORMATION, "Succès", "Le fichier PDF a été généré avec succès.");
            } catch (Exception e) {
                e.printStackTrace();
                showAlert(Alert.AlertType.ERROR, "Erreur", "Une erreur est survenue lors de la génération du PDF.");
            }
        }
    }

    private void showAlert(Alert.AlertType type, String title, String message) {
        Alert alert = new Alert(type);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(message);
        alert.showAndWait();
    }

    public void setPrimaryStage(Stage primaryStage) {

    }

    public void setUser(User currentUser) {
    }
}