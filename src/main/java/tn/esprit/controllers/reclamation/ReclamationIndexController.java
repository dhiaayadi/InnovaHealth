package tn.esprit.controllers.reclamation;

import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.scene.layout.*;
import javafx.stage.Stage;
import tn.esprit.entities.Reclamation;
import services.ReclamationService;

import java.io.IOException;
import java.net.URL;
import java.time.format.DateTimeFormatter;
import java.util.List;
import java.util.ResourceBundle;

public class ReclamationIndexController implements Initializable {

    @FXML private Button dashboardBtn;
    @FXML private Button servicesBtn;
    @FXML private Button rendezVousBtn;
    @FXML private Button reclamationsBtn;
    @FXML private Button logoutBtn;

    @FXML private TextField searchField;
    @FXML private ComboBox<String> filterCombo;
    @FXML private TilePane reclamationCardsContainer;
    @FXML private Pagination pagination;

    private ReclamationService reclamationService;
    private static final int ITEMS_PER_PAGE = 6;

    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        reclamationService = new ReclamationService();

        // Set up filter options
        filterCombo.getItems().addAll("Toutes", "En attente", "Résolues");
        filterCombo.setValue("Toutes");

        // Add listeners
        searchField.textProperty().addListener((obs, oldVal, newVal) -> loadReclamations());
        filterCombo.valueProperty().addListener((obs, oldVal, newVal) -> loadReclamations());

        // Set up pagination
        pagination.currentPageIndexProperty().addListener((obs, oldVal, newVal) -> loadReclamations());

        // Load initial data
        loadReclamations();
    }

    /**
     * Loads reclamations and displays them in cards
     */
    private void loadReclamations() {
        try {
            reclamationCardsContainer.getChildren().clear();

            List<Reclamation> reclamations;
            try {
                reclamations = reclamationService.getAll();
            } catch (RuntimeException e) {
                // Handle database connection error
                showAlert(Alert.AlertType.ERROR, "Erreur de Connexion",
                        "Impossible de charger les réclamations: erreur de connexion à la base de données.");

                // Create empty placeholder card when database is unavailable
                VBox errorCard = createErrorCard("Impossible de charger les réclamations",
                        "Une erreur de connexion à la base de données s'est produite. Veuillez vérifier votre connexion et réessayer.");
                reclamationCardsContainer.getChildren().add(errorCard);

                // Set pagination to one page
                pagination.setPageCount(1);
                return;
            }

            // Apply filters
            String searchText = searchField.getText().toLowerCase();
            String filterValue = filterCombo.getValue();

            // Filter based on search text and filter selection
            // This is just a placeholder for the actual filtering logic

            // Calculate pagination
            int totalItems = reclamations.size();
            int totalPages = (int) Math.ceil((double) totalItems / ITEMS_PER_PAGE);
            pagination.setPageCount(Math.max(1, totalPages));

            int startIndex = pagination.getCurrentPageIndex() * ITEMS_PER_PAGE;
            int endIndex = Math.min(startIndex + ITEMS_PER_PAGE, totalItems);

            if (totalItems == 0) {
                // Display a message when no items are found
                VBox noDataCard = createErrorCard("Aucune réclamation",
                        "Aucune réclamation n'a été trouvée. Vous pouvez créer une nouvelle réclamation.");
                reclamationCardsContainer.getChildren().add(noDataCard);
                return;
            }

            // Create reclamation cards
            DateTimeFormatter formatter = DateTimeFormatter.ofPattern("dd/MM/yyyy");

            for (int i = startIndex; i < endIndex; i++) {
                Reclamation reclamation = reclamations.get(i);

                // Create card UI
                VBox card = createReclamationCard(reclamation);
                reclamationCardsContainer.getChildren().add(card);
            }
        } catch (Exception e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de charger les réclamations: " + e.getMessage());
        }
    }

    /**
     * Creates a reclamation card UI component
     */
    private VBox createReclamationCard(Reclamation reclamation) {
        VBox card = new VBox();
        card.getStyleClass().add("reclamation-card");
        card.setStyle("-fx-background-color: white; -fx-background-radius: 8px; -fx-effect: dropshadow(gaussian, rgba(0,0,0,0.2), 10, 0, 0, 3); -fx-padding: 15; -fx-spacing: 10; -fx-pref-width: 350; -fx-pref-height: 200;");

        // Card title
        Label titleLabel = new Label(reclamation.getName());
        titleLabel.setStyle("-fx-font-weight: bold; -fx-font-size: 18px;");

        // Card type
        Label typeLabel = new Label(reclamation.getType());
        typeLabel.setStyle("-fx-text-fill: #7f8c8d; -fx-font-size: 14px;");

        // Status indicator
        HBox statusBox = new HBox();
        statusBox.setSpacing(5);

        Circle statusCircle = new Circle(5);
        boolean isResolved = reclamation.getDateResolution() != null;
        statusCircle.setStyle("-fx-fill: " + (isResolved ? "#4CAF50" : "#FFA500"));

        Label statusLabel = new Label(isResolved ? "Résolu" : "En attente");
        statusLabel.setStyle("-fx-text-fill: " + (isResolved ? "#4CAF50" : "#FFA500") + "; -fx-font-weight: bold;");

        statusBox.getChildren().addAll(statusCircle, statusLabel);

        // Submission date
        Label dateLabel = new Label("Soumis le: " + reclamation.getDateSoumission().format(DateTimeFormatter.ofPattern("dd/MM/yyyy")));
        dateLabel.setStyle("-fx-text-fill: #7f8c8d;");

        // View details button
        Button viewButton = new Button("Voir détails");
        viewButton.setStyle("-fx-background-color: #4267B2; -fx-text-fill: white; -fx-font-weight: bold;");
        viewButton.setOnAction(e -> viewReclamationDetails(reclamation.getId()));

        // Add all elements to card
        card.getChildren().addAll(titleLabel, typeLabel, statusBox, dateLabel, new Region(), viewButton);
        VBox.setVgrow(card.getChildren().get(4), Priority.ALWAYS);

        return card;
    }

    /**
     * View details of a reclamation
     */
    private void viewReclamationDetails(int reclamationId) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/Reclamation/ShowReclamation.fxml"));
            Parent root = loader.load();

            ShowReclamationController controller = loader.getController();
            controller.loadReclamation(reclamationId);

            // Fix for NullPointerException: use reclamationCardsContainer instead of reclamationsBtn
            // to get the scene window when reclamationsBtn might be null
            Stage stage;
            if (reclamationsBtn != null && reclamationsBtn.getScene() != null) {
                stage = (Stage) reclamationsBtn.getScene().getWindow();
            } else if (reclamationCardsContainer != null && reclamationCardsContainer.getScene() != null) {
                stage = (Stage) reclamationCardsContainer.getScene().getWindow();
            } else {
                // If all else fails, create a new stage
                stage = new Stage();
            }
            
            stage.setScene(new Scene(root));
            stage.setTitle("Détails de la réclamation");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible d'afficher les détails de la réclamation: " + e.getMessage());
        }
    }

    @FXML
    public void handleDashboard() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/hello-view.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) dashboardBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Dashboard");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de naviguer vers le dashboard: " + e.getMessage());
        }
    }

    @FXML
    public void handleServices() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/Service.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) servicesBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Services");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de naviguer vers les services: " + e.getMessage());
        }
    }

    @FXML
    public void handleRendezVous() {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/RendezVousList.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) rendezVousBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Rendez-vous");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de naviguer vers les rendez-vous: " + e.getMessage());
        }
    }

    @FXML
    public void handleLogout() {
        // Implement logout logic here
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/hello-view.fxml"));
            Parent root = loader.load();
            Stage stage = (Stage) logoutBtn.getScene().getWindow();
            stage.setScene(new Scene(root));
            stage.setTitle("Dashboard");
            stage.show();
        } catch (IOException e) {
            e.printStackTrace();
            showAlert(Alert.AlertType.ERROR, "Erreur", "Impossible de naviguer vers le dashboard: " + e.getMessage());
        }
    }

    private void showAlert(Alert.AlertType alertType, String title, String content) {
        Alert alert = new Alert(alertType);
        alert.setTitle(title);
        alert.setHeaderText(null);
        alert.setContentText(content);
        alert.showAndWait();
    }

    public void setPrimaryStage(Stage primaryStage) {
    }

    // Helper class to create a visual circle
    private class Circle extends Region {
        private final double radius;

        public Circle(double radius) {
            this.radius = radius;
            setPrefSize(radius * 2, radius * 2);
            setMinSize(radius * 2, radius * 2);
            setMaxSize(radius * 2, radius * 2);
        }
    }

    /**
     * Creates an error card to display when there's a database error
     */
    private VBox createErrorCard(String title, String message) {
        VBox card = new VBox(15);
        card.setStyle("-fx-background-color: #f8d7da; -fx-padding: 25; -fx-background-radius: 8px; " +
                "-fx-border-color: #f5c6cb; -fx-border-radius: 8px; -fx-alignment: center; " +
                "-fx-min-width: 500; -fx-min-height: 200;");

        Label titleLabel = new Label(title);
        titleLabel.setStyle("-fx-font-weight: bold; -fx-font-size: 18px; -fx-text-fill: #721c24;");

        Label messageLabel = new Label(message);
        messageLabel.setStyle("-fx-font-size: 14px; -fx-text-fill: #721c24; -fx-wrap-text: true; -fx-text-alignment: center;");

        Button retryButton = new Button("Réessayer");
        retryButton.setStyle("-fx-background-color: #dc3545; -fx-text-fill: white; -fx-font-weight: bold; -fx-padding: 10 20;");
        retryButton.setOnAction(e -> loadReclamations());

        card.getChildren().addAll(titleLabel, messageLabel, new Region(), retryButton);
        VBox.setVgrow(card.getChildren().get(2), Priority.ALWAYS);

        return card;
    }
} 