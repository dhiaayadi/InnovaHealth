package controller;

import entities.Formation;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Button;
import javafx.scene.control.ButtonType;
import javafx.scene.control.Label;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.AnchorPane;
import javafx.stage.Stage;
import services.ServiceCategorie;
import services.ServiceFormation;

import java.io.File;
import java.io.IOException;
import java.net.URL;
import java.sql.SQLException;
import java.util.Optional;
import java.util.ResourceBundle;
import javafx.scene.Node;

public class itemFormationController implements Initializable {

    @FXML
    private Button btnModifierFormation;

    @FXML
    private Button btnSupprimerFormation;

    @FXML
    private ImageView imgFormation;

    @FXML
    private AnchorPane itemFormationPane;

    @FXML
    private Label labelCateg;

    @FXML
    private Label labelDateDebut;

    @FXML
    private Label labelPrix;

    @FXML
    private Label labelDateFin;

    @FXML
    private Label labelLieu;

    @FXML
    private Label labelTitre;

    private static int id;

    public int getId(){
        return this.id;
    }

    ServiceCategorie sc = new ServiceCategorie();

    Formation form;
    public void setData(Formation form){
        this.form = form;

        try {
            labelCateg.setText(sc.getById(form.getCategorie_id()).getNom());
        } catch (SQLException e) {
            throw new RuntimeException(e);
        }
        labelTitre.setText(form.getTitre());
        labelDateDebut.setText(String.valueOf(form.getDate_debut()));
        labelDateFin.setText(String.valueOf(form.getDate_fin()));
        labelLieu.setText(form.getLieu());
        labelPrix.setText(String.valueOf(form.getPrix()));
        
        // Updated image loading logic with better diagnostics
        loadFormationImage(form);
        
        this.id=form.getId();
    }
    
    /**
     * Load the formation image with better error handling and logging
     */
    private void loadFormationImage(Formation formation) {
        try {
            String imagePath = formation.getImage();
            System.out.println("Attempting to load image with path: " + imagePath);
            
            if (imagePath == null || imagePath.trim().isEmpty()) {
                System.out.println("Image path is null or empty, using default image");
                useDefaultImage();
                return;
            }
            
            // Try approach 1: Absolute file path from uploads folder
            File uploadsFile = new File("src/main/java/uploads/" + imagePath);
            System.out.println("Checking path: " + uploadsFile.getAbsolutePath() + " exists: " + uploadsFile.exists());
            
            if (uploadsFile.exists()) {
                System.out.println("Loading image from uploads folder: " + uploadsFile.getAbsolutePath());
                imgFormation.setImage(new Image(uploadsFile.toURI().toString()));
                return;
            }
            
            // Try approach 2: Try with absolute path if the image name contains a path
            File absoluteFile = new File(imagePath);
            System.out.println("Checking absolute path: " + absoluteFile.getAbsolutePath() + " exists: " + absoluteFile.exists());
            
            if (absoluteFile.exists()) {
                System.out.println("Loading image from absolute path: " + absoluteFile.getAbsolutePath());
                imgFormation.setImage(new Image(absoluteFile.toURI().toString()));
                return;
            }
            
            // Try approach 3: Use resource URL
            URL resourceUrl = getClass().getResource("/uploads/" + imagePath);
            System.out.println("Resource URL: " + (resourceUrl != null ? resourceUrl.toString() : "null"));
            
            if (resourceUrl != null) {
                System.out.println("Loading image from resources: " + resourceUrl);
                imgFormation.setImage(new Image(resourceUrl.toString()));
                return;
            }
            
            // Try approach 4: Extract just the filename and try again
            String fileName = new File(imagePath).getName();
            File simpleFile = new File("src/main/java/uploads/" + fileName);
            System.out.println("Checking simplified path: " + simpleFile.getAbsolutePath() + " exists: " + simpleFile.exists());
            
            if (simpleFile.exists()) {
                System.out.println("Loading image from uploads with just filename: " + simpleFile.getAbsolutePath());
                imgFormation.setImage(new Image(simpleFile.toURI().toString()));
                return;
            }
            
            // If all attempts fail, use default image
            System.out.println("All image loading attempts failed, using default image");
            useDefaultImage();
            
        } catch (Exception e) {
            System.err.println("Error loading image: " + e.getMessage());
            e.printStackTrace();
            useDefaultImage();
        }
    }
    
    private void useDefaultImage() {
        try {
            // Try to load from gui/img/formation.png (our current fallback)
            URL formationIconUrl = getClass().getResource("/gui/img/formation.png");
            if (formationIconUrl != null) {
                imgFormation.setImage(new Image(formationIconUrl.toString()));
                return;
            }
            
            // If that fails, try another image from the gui/img folder
            URL alternativeIconUrl = getClass().getResource("/gui/img/category.png");
            if (alternativeIconUrl != null) {
                imgFormation.setImage(new Image(alternativeIconUrl.toString()));
                return;
            }
            
            // Last resort - try to use any image from resources
            URL lastResortUrl = getClass().getResource("/default.png");
            if (lastResortUrl != null) {
                imgFormation.setImage(new Image(lastResortUrl.toString()));
            }
        } catch (Exception ex) {
            System.err.println("Could not load any placeholder image: " + ex.getMessage());
        }
    }

    @FXML
    void open_UpdateFormation(ActionEvent event) throws IOException {
        Parent fxml= FXMLLoader.load(getClass().getResource("/gui/updateFormation.fxml"));
        Stage stage = new Stage();
        stage.setTitle("Update Formation");
        stage.setScene(new Scene(fxml));
        stage.showAndWait();
    }

    @FXML
    void supprimerFormation(ActionEvent event) throws SQLException {
        ServiceFormation sf = new ServiceFormation();

        // Afficher une boîte de dialogue de confirmation
        Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
        alert.setTitle("Confirmation");
        alert.setHeaderText("Voulez-vous vraiment supprimer cette Formation ?");
        Optional<ButtonType> result = alert.showAndWait();
        if (result.isPresent() && result.get() == ButtonType.OK) {
            try {
                // Récupérer l'ID de la formation sélectionnée
                int id = this.form.getId();

                // Supprimer la formation de la base de données
                sf.supprimer(id);
                
                // Show success notification
                Alert success = new Alert(Alert.AlertType.INFORMATION);
                success.setTitle("Succès");
                success.setHeaderText("Formation supprimée");
                success.setContentText("La formation a été supprimée avec succès.");
                success.showAndWait();
                
                // Find the parent controller to refresh the list
                refreshParentList();
            } catch (SQLException e) {
                System.err.println("Error deleting formation: " + e.getMessage());
                
                // Show error notification
                Alert error = new Alert(Alert.AlertType.ERROR);
                error.setTitle("Erreur");
                error.setHeaderText("Erreur lors de la suppression");
                error.setContentText("Impossible de supprimer la formation: " + e.getMessage());
                error.showAndWait();
            }
        }
    }

    /**
     * Find the parent controller and refresh the formation list
     */
    private void refreshParentList() {
        try {
            // Navigate up the scene graph to find the listFormationPane
            Node parent = itemFormationPane;
            while (parent != null && !(parent.getId() != null && parent.getId().equals("listFormationPane"))) {
                parent = parent.getParent();
            }
            
            if (parent != null) {
                // Found the list pane, now find its controller
                Scene scene = parent.getScene();
                if (scene != null) {
                    for (Node node : scene.getRoot().lookupAll("#listFormationPane")) {
                        Object controller = node.getProperties().get("controller");
                        if (controller instanceof listFormationController) {
                            ((listFormationController) controller).refreshFormations();
                            return;
                        }
                    }
                }
            }
            
            // If we can't find the controller through the scene graph,
            // try a more direct approach by loading the controller
            try {
                FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/listFormation.fxml"));
                loader.load(); // We don't need the loaded object, just the controller
                listFormationController controller = loader.getController();
                controller.refreshFormations();
            } catch (IOException e) {
                System.err.println("Could not refresh formations list: " + e.getMessage());
            }
        } catch (Exception e) {
            System.err.println("Error refreshing formation list: " + e.getMessage());
        }
    }

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        // Nothing to initialize yet
    }
}
