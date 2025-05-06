package controller;

import javafx.application.Application;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.stage.Stage;

/**
 * Example of how to use the admin menu template.
 * This class shows how to load the template and then load content into it.
 */
public class DashboardController extends Application {

    @Override
    public void start(Stage primaryStage) throws Exception {
        // Load the template
        FXMLLoader loader = new FXMLLoader(getClass().getResource("/AdminMenuTemplate.fxml"));
        Parent root = loader.load();
        
        // Get the template controller
        AdminMenuTemplateController controller = loader.getController();
        
        // Load the dashboard content into the template
        controller.loadContent("/AdminDashboard.fxml");
        
        // Create and set the scene
        Scene scene = new Scene(root, 1315, 810);
        primaryStage.setTitle("InnovaHealth Admin Dashboard");
        primaryStage.setScene(scene);
        primaryStage.show();
    }
    
    /**
     * Main method to launch the application
     */
    public static void main(String[] args) {
        launch(args);
    }
}
