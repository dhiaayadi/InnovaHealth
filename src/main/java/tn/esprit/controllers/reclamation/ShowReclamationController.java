package tn.esprit.controllers.reclamation;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.scene.control.Alert.AlertType;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.control.ScrollPane;
import javafx.scene.control.TextArea;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;

import tn.esprit.entities.Reclamation;
import tn.esprit.entities.Reponse;
import services.ReclamationService;

import java.io.File;
import java.io.IOException;
import java.time.LocalDate;
import java.time.format.DateTimeFormatter;

public class ShowReclamationController {

    @FXML private ScrollPane scrollPane;
    @FXML private Label nameLabel;
    @FXML private Label typeLabel;
    @FXML private Label submissionDateLabel;
    @FXML private Label resolutionDateLabel;
    @FXML private Label statusLabel;
    @FXML private TextArea commentaireArea;
    @FXML private VBox imageContainer;
    @FXML private VBox reponsesContainer;

    private ReclamationService reclamationService;
    private Reclamation currentReclamation;
    private int reclamationId;

    @FXML
    public void initialize() {
        // Initialize services
        reclamationService = new ReclamationService();
    }

    public void loadReclamation(int id) {
        try {
            this.reclamationId = id;
            currentReclamation = reclamationService.getById(id);
            
            if (currentReclamation != null) {
                // Set basic info
                nameLabel.setText(currentReclamation.getName());
                typeLabel.setText(currentReclamation.getType());
                
                // Format dates
                DateTimeFormatter formatter = DateTimeFormatter.ofPattern("dd MMMM yyyy");
                submissionDateLabel.setText(currentReclamation.getDateSoumission().format(formatter));
                
                // Set status and resolution date
                boolean isResolved = currentReclamation.getDateResolution() != null;
                if (isResolved) {
                    statusLabel.setText("Résolu");
                    statusLabel.setStyle("-fx-text-fill: #4CAF50; -fx-font-weight: bold;");
                    resolutionDateLabel.setText(currentReclamation.getDateResolution().format(formatter));
                } else {
                    statusLabel.setText("En attente");
                    statusLabel.setStyle("-fx-text-fill: #FFA500; -fx-font-weight: bold;");
                    resolutionDateLabel.setText("Non résolu");
                }
                
                // Set comment
                commentaireArea.setText(currentReclamation.getCommentaire());
                
                // Load image if available
                loadImage();
                
            } else {
                showAlert(AlertType.ERROR, "Erreur", "Impossible de charger les détails de la réclamation.");
                handleBack();
            }
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(AlertType.ERROR, "Erreur", "Une erreur s'est produite: " + e.getMessage());
        }
    }
    
    private void loadImage() {
        imageContainer.getChildren().clear();
        
        if (currentReclamation.getImage() != null && !currentReclamation.getImage().isEmpty()) {
            try {
                File imageFile = new File("src/main/resources/images/" + currentReclamation.getImage());
                if (imageFile.exists()) {
                    Image image = new Image(imageFile.toURI().toString());
                    ImageView imageView = new ImageView(image);
                    imageView.setFitWidth(500);
                    imageView.setPreserveRatio(true);
                    imageContainer.getChildren().add(imageView);
                } else {
                    Label noImageLabel = new Label("Image non disponible");
                    noImageLabel.setStyle("-fx-text-fill: #999;");
                    imageContainer.getChildren().add(noImageLabel);
                }
            } catch (Exception e) {
                e.printStackTrace();
                Label errorLabel = new Label("Erreur lors du chargement de l'image");
                errorLabel.setStyle("-fx-text-fill: #f44336;");
                imageContainer.getChildren().add(errorLabel);
            }
        } else {
            Label noImageLabel = new Label("Aucune image associée");
            noImageLabel.setStyle("-fx-text-fill: #999;");
            imageContainer.getChildren().add(noImageLabel);
        }
    }

    @FXML
    public void handleAddReponse() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/Reclamation/AddReponse.fxml"));
            Parent root = loader.load();
            
            // Pass the reclamation ID to the AddReponseController if that controller accepts it
            // AddReponseController controller = loader.getController();
            // controller.setReclamationId(reclamationId);
            
            Stage stage = new Stage();
            stage.setTitle("Ajouter une réponse");
            stage.setScene(new Scene(root));
            stage.showAndWait();
            
            // Refresh the view after adding a response
            loadReclamation(reclamationId);
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(AlertType.ERROR, "Erreur", "Impossible d'ouvrir le formulaire de réponse: " + e.getMessage());
        }
    }

    @FXML
    public void handleMarkAsResolved() {
        try {
            if (currentReclamation != null) {
                currentReclamation.setDateResolution(LocalDate.now());
                reclamationService.update(currentReclamation);
                
                // Reload to update the UI
                loadReclamation(reclamationId);
                showAlert(AlertType.INFORMATION, "Succès", "La réclamation a été marquée comme résolue.");
            }
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(AlertType.ERROR, "Erreur", "Impossible de marquer la réclamation comme résolue: " + e.getMessage());
        }
    }

    @FXML
    public void handleMarkAsPending() {
        try {
            if (currentReclamation != null) {
                currentReclamation.setDateResolution(null);
                reclamationService.update(currentReclamation);
                
                // Reload to update the UI
                loadReclamation(reclamationId);
                showAlert(AlertType.INFORMATION, "Succès", "La réclamation a été marquée comme en attente.");
            }
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(AlertType.ERROR, "Erreur", "Impossible de marquer la réclamation comme en attente: " + e.getMessage());
        }
    }

    @FXML
    public void handleBack() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/hello-view.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) scrollPane.getScene().getWindow();
            Scene scene = new Scene(root);
            stage.setScene(scene);
            stage.setTitle("Dashboard");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(AlertType.ERROR, "Erreur", "Impossible de naviguer vers le dashboard: " + e.getMessage());
        }
    }
    
    private void showAlert(AlertType alertType, String title, String content) {
        Alert alert = new Alert(alertType);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(content);
        alert.showAndWait();
    }
} 