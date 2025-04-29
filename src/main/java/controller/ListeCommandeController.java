package controller;

import entite.commande;
import entite.Offre;
import javafx.animation.FadeTransition;
import javafx.beans.property.SimpleStringProperty;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Node;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.*;
import javafx.scene.control.cell.PropertyValueFactory;
import javafx.scene.layout.StackPane;
import javafx.scene.layout.VBox;
import javafx.stage.Stage;
import javafx.util.Duration;
import service.commandeService;

import java.io.IOException;
import java.net.URL;
import java.util.ResourceBundle;
import java.util.stream.Collectors;

public class ListeCommandeController implements Initializable {

    // Navigation panes
    @FXML private ScrollPane offresPane;
    @FXML private StackPane commandesPane;

    // Navigation buttons
    @FXML private VBox navButtonsContainer;
    @FXML private Button dashboardBtn;
    @FXML private Button homeBtn;
    @FXML private Button offresBtn;
    @FXML private Button sponsorsBtn;
    @FXML private Button commandesBtn;

    // TableView and columns
    @FXML private TableView<commande> commandesTable;
    @FXML private TableColumn<commande, Integer> colId;
    @FXML private TableColumn<commande, String> colNom;
    @FXML private TableColumn<commande, String> colPrenom;
    @FXML private TableColumn<commande, String> colEmail;
    @FXML private TableColumn<commande, Double> colMontant;
    @FXML private TableColumn<commande, String> colDate;
    @FXML private TableColumn<commande, String> colAdresse;
    @FXML private TableColumn<commande, String> colOffres;
    @FXML private TableColumn<commande, Void> colActions;

    private boolean navVisible = true;
    private Stage primaryStage;
    private commandeService cmdService = new commandeService();
    private ObservableList<commande> commandesList = FXCollections.observableArrayList();

    public void setPrimaryStage(Stage primaryStage) {
        this.primaryStage = primaryStage;
    }

    @Override
    public void initialize(URL location, ResourceBundle resources) {
        setupNavigation();
        setupCommandesTable();
        loadCommandesData();
        toggleNavigation();
    }

    private void setupNavigation() {
        if (dashboardBtn != null) dashboardBtn.setOnAction(this::showDashboard);
        if (homeBtn != null) homeBtn.setOnAction(this::showHome);
        if (offresBtn != null) offresBtn.setOnAction(this::showOffres);
        if (sponsorsBtn != null) sponsorsBtn.setOnAction(this::showSponsors);
        if (commandesBtn != null) commandesBtn.setOnAction(this::showCommandes);
    }

    private void setupCommandesTable() {
        // Configure les colonnes
        colId.setCellValueFactory(new PropertyValueFactory<>("id"));
        colNom.setCellValueFactory(new PropertyValueFactory<>("nom"));
        colPrenom.setCellValueFactory(new PropertyValueFactory<>("prenom"));
        colEmail.setCellValueFactory(new PropertyValueFactory<>("adresseMail"));
        colMontant.setCellValueFactory(new PropertyValueFactory<>("montantTotal"));
        colDate.setCellValueFactory(cellData ->
                new SimpleStringProperty(cellData.getValue().getCreatedAt().toString()));
        colAdresse.setCellValueFactory(new PropertyValueFactory<>("adresseComplete"));

        // Nouvelle colonne pour les offres
        colOffres.setCellValueFactory(cellData -> {
            commande cmd = cellData.getValue();
            String offres = cmd.getOffres().stream()
                    .map(Offre::getTitre)
                    .collect(Collectors.joining(", "));
            return new SimpleStringProperty(offres.isEmpty() ? "Aucune" : offres);
        });

        // Configure la colonne d'actions avec uniquement le bouton Supprimer
        colActions.setCellFactory(param -> new TableCell<>() {
            private final Button deleteBtn = new Button("Supprimer");

            {
                deleteBtn.getStyleClass().add("delete-btn");
                deleteBtn.setOnAction(event -> {
                    commande cmd = getTableView().getItems().get(getIndex());
                    deleteCommande(cmd);
                });
            }

            @Override
            protected void updateItem(Void item, boolean empty) {
                super.updateItem(item, empty);
                if (empty) {
                    setGraphic(null);
                } else {
                    setGraphic(deleteBtn);
                }
            }
        });
    }

    private void loadCommandesData() {
        commandesList.clear();
        commandesList.addAll(cmdService.getAllCommandes());
        commandesTable.setItems(commandesList);
    }

    private void deleteCommande(commande cmd) {
        Alert alert = new Alert(Alert.AlertType.CONFIRMATION);
        alert.setTitle("Confirmation de suppression");
        alert.setHeaderText("Supprimer la commande #" + cmd.getId());
        alert.setContentText("Êtes-vous sûr de vouloir supprimer cette commande ?");

        alert.showAndWait().ifPresent(response -> {
            if (response == ButtonType.OK) {
                boolean success = cmdService.deleteCommande(cmd.getId());
                if (success) {
                    showAlert(Alert.AlertType.INFORMATION, "Succès", "Commande supprimée avec succès");
                    loadCommandesData();
                } else {
                    showAlert(Alert.AlertType.ERROR, "Erreur", "Échec de la suppression de la commande");
                }
            }
        });
    }

    @FXML
    public void showSponsors(ActionEvent event) {
        loadFXMLView(event, "/ajouter_sponsor.fxml", "sponsor", controller -> {
            if (controller instanceof AjouterSponsorController) {
                ((AjouterSponsorController) controller).setStage(primaryStage);
            }
        });
    }

    @FXML
    public void showOffres(ActionEvent event) {
        loadFXMLView(event, "/offre_ajout.fxml", "offres", controller -> {
            if (controller instanceof OffreController) {
                ((OffreController) controller).setPrimaryStage(primaryStage);
            }
        });
    }

    private void loadFXMLView(ActionEvent event, String fxmlPath, String viewName, java.util.function.Consumer<Object> controllerSetup) {
        try {
            if (primaryStage == null && event.getSource() instanceof Node) {
                primaryStage = (Stage) ((Node) event.getSource()).getScene().getWindow();
            }

            FXMLLoader loader = new FXMLLoader(getClass().getResource(fxmlPath));
            Parent root = loader.load();
            Object controller = loader.getController();

            if (controller != null) {
                controllerSetup.accept(controller);
            }

            Scene scene = primaryStage.getScene();
            if (scene == null) {
                scene = new Scene(root);
                primaryStage.setScene(scene);
            } else {
                scene.setRoot(root);
            }

            primaryStage.show();
        } catch (IOException e) {
            showAlert(Alert.AlertType.ERROR, "Erreur", "Erreur lors du chargement de la vue " + viewName);
            e.printStackTrace();
        }
    }

    private void showDashboard(ActionEvent event) {
        if (offresPane != null && commandesPane != null) {
            offresPane.setVisible(false);
            commandesPane.setVisible(false);
        }
    }

    private void showHome(ActionEvent event) {
        if (offresPane != null && commandesPane != null) {
            offresPane.setVisible(false);
            commandesPane.setVisible(false);
        }
    }

    private void showCommandes(ActionEvent event) {
        if (offresPane != null && commandesPane != null) {
            offresPane.setVisible(false);
            commandesPane.setVisible(true);
        }
    }

    @FXML
    private void toggleNavigation() {
        navVisible = !navVisible;
        if (navButtonsContainer != null) {
            FadeTransition fade = new FadeTransition(Duration.millis(300), navButtonsContainer);
            fade.setFromValue(navVisible ? 0 : 1);
            fade.setToValue(navVisible ? 1 : 0);
            navButtonsContainer.setDisable(!navVisible);
            fade.play();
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