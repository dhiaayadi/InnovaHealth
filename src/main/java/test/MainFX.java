package test;

import javafx.application.Application;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.control.Alert;
import javafx.stage.Stage;

public class MainFX extends Application {

    @Override
    public void start(Stage primaryStage) throws Exception {
        try {
            // Charger le fichier FXML
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/FrontRendezVousCombined.fxml"));

            // Utiliser Parent au lieu de VBox spécifique (plus flexible)
            Parent root = loader.load();

            // Créer la scène avec la taille adaptée à votre FXML
            Scene scene = new Scene(root, 1315, 810); // Correspond aux dimensions prefWidth/prefHeight de votre AnchorPane

            // Charger le style CSS
            String css = getClass().getResource("/style.css").toExternalForm();
            scene.getStylesheets().add(css);

            // Configurer la fenêtre principale
            primaryStage.setTitle("Gestion des Rendez-Vous - Innova Health");
            primaryStage.setScene(scene);
            primaryStage.setMinWidth(1315);
            primaryStage.setMinHeight(810);
            primaryStage.show();

        } catch (Exception e) {
            e.printStackTrace();
            System.err.println("Erreur lors du chargement de l'interface : " + e.getMessage());
            showErrorAlert("Erreur", "Impossible de charger l'interface", e.getMessage());
        }
    }

    private void showErrorAlert(String title, String header, String content) {
        Alert alert = new Alert(Alert.AlertType.ERROR);
        alert.setTitle(title);
        alert.setHeaderText(header);
        alert.setContentText(content);
        alert.showAndWait();
    }

    public static void main(String[] args) {
        // Vérifier que JavaFX est bien initialisé
        try {
            launch(args);
        } catch (Exception e) {
            System.err.println("Erreur lors du lancement de l'application : " + e.getMessage());
            e.printStackTrace();
        }
    }
}