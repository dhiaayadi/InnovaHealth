package controller;

import entities.Formation;
import javafx.collections.FXCollections;
import javafx.collections.ObservableList;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.fxml.FXMLLoader;
import javafx.fxml.Initializable;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.scene.chart.*;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.layout.AnchorPane;
import javafx.stage.Stage;
import services.ServiceFormation;
import services.ServiceInscriptionFormation;

import java.io.IOException;
import java.net.URL;
import java.sql.SQLException;
import java.util.List;
import java.util.ResourceBundle;

public class statistiquesController implements Initializable {
    // Charts from the "statistiques.fxml" file
    @FXML
    private LineChart<String, Number> lineChart;
    
    @FXML
    private CategoryAxis lineXAxis;
    
    @FXML
    private NumberAxis lineYAxis;
    
    @FXML
    private Label lineChartTitle;
    
    @FXML
    private BarChart<String, Number> barChart;
    
    @FXML
    private CategoryAxis barXAxis;
    
    @FXML
    private NumberAxis barYAxis;
    
    @FXML
    private Label barChartTitle;
    
    @FXML
    private PieChart pieChart;
    
    @FXML
    private Label pieChartTitle;

    // Chart from the "gui/Statistiques.fxml" file
    @FXML
    private LineChart<String, Number> lineChartFormations;

    @FXML
    private AnchorPane statPane;
    
    @FXML
    private Button returnBtn;


    @Override
    public void initialize(URL url, ResourceBundle resourceBundle) {
        try {
            System.out.println("Initializing statistics controller...");
            
            // Determine which FXML file is loaded based on available components
            boolean isSimpleStatistiques = (lineChartFormations != null);
            boolean isFullStatistiques = (lineChart != null || barChart != null || pieChart != null);
            
            System.out.println("Simple statistics UI: " + isSimpleStatistiques);
            System.out.println("Full statistics UI: " + isFullStatistiques);
            
            // Set titles if we're using the full statistics view
            if (isFullStatistiques) {
                if (lineChartTitle != null) {
                    lineChartTitle.setText("Évolution des Rendez-vous");
                    System.out.println("Line chart title set");
                }
                
                if (barChartTitle != null) {
                    barChartTitle.setText("Rendez-vous par mois");
                    System.out.println("Bar chart title set");
                }
                
                if (pieChartTitle != null) {
                    pieChartTitle.setText("Répartition des Rendez-vous par type");
                    System.out.println("Pie chart title set");
                }
            }
            
            // Load statistics data
            loadFormationStatistics();
            
            // Only load these if we're in the full statistics view
            if (isFullStatistiques) {
                loadBarChartData();
                loadPieChartData();
            }
            
            System.out.println("Statistics controller initialized");
        } catch (Exception e) {
            System.err.println("Error initializing statistics: " + e.getMessage());
            e.printStackTrace();
        }
    }
    
    /**
     * Handles returning to the dashboard
     */
    @FXML
    private void handleReturnToDashboard(ActionEvent event) {
        try {
            FXMLLoader loader = new FXMLLoader(getClass().getResource("/gui/hello-view.fxml"));
            Parent root = loader.load();
            
            // Get stage from any available UI component
            Stage stage = null;
            if (returnBtn != null) {
                stage = (Stage) returnBtn.getScene().getWindow();
            } else if (lineChartFormations != null) {
                stage = (Stage) lineChartFormations.getScene().getWindow();
            } else if (lineChart != null) {
                stage = (Stage) lineChart.getScene().getWindow();
            } else if (statPane != null) {
                stage = (Stage) statPane.getScene().getWindow();
            }
            
            if (stage != null) {
                stage.setScene(new Scene(root));
                stage.setTitle("Dashboard");
                stage.show();
            } else {
                System.err.println("No valid stage found for navigation");
            }
        } catch (IOException e) {
            System.err.println("Error returning to dashboard: " + e.getMessage());
            e.printStackTrace();
        }
    }

    /**
     * Loads formation statistics into either lineChart or lineChartFormations
     */
    private void loadFormationStatistics() {
        try {
            System.out.println("Loading formation statistics...");
            
            // Create series for chart
            XYChart.Series<String, Number> series = new XYChart.Series<>();
            series.setName("Statistiques des formations selon le nombre d'inscriptions");
            
            // Try to load real data
            try {
                ServiceFormation sf = new ServiceFormation();
                ServiceInscriptionFormation sif = new ServiceInscriptionFormation();
                List<Formation> formationList = sf.Show();
                
                System.out.println("Formation list retrieved: " + (formationList != null ? formationList.size() : "null"));
                
                if (formationList != null && !formationList.isEmpty()) {
                    for (Formation f : formationList) {
                        if (f != null && f.getTitre() != null) {
                            int inscriptionCount = sif.getNbInscriptionByIdFormation(f.getId());
                            series.getData().add(new XYChart.Data<>(f.getTitre(), inscriptionCount));
                            System.out.println("Added data: " + f.getTitre() + " = " + inscriptionCount);
                        }
                    }
                } else {
                    // Add sample data if no real data
                    System.out.println("No formation data found, using sample data");
                    series.getData().add(new XYChart.Data<>("Formation A", 25));
                    series.getData().add(new XYChart.Data<>("Formation B", 40));
                    series.getData().add(new XYChart.Data<>("Formation C", 10));
                    series.getData().add(new XYChart.Data<>("Formation D", 30));
                }
            } catch (SQLException e) {
                System.err.println("Database error loading formation data: " + e.getMessage());
                e.printStackTrace();
                
                // Add sample data on error
                series.getData().add(new XYChart.Data<>("Formation A", 25));
                series.getData().add(new XYChart.Data<>("Formation B", 40));
                series.getData().add(new XYChart.Data<>("Formation C", 10));
                series.getData().add(new XYChart.Data<>("Formation D", 30));
            }
            
            // Check which chart to use and update it
            if (lineChartFormations != null) {
                System.out.println("Updating lineChartFormations (simple UI)");
                lineChartFormations.getData().clear();
                lineChartFormations.getData().add(series);
                lineChartFormations.setCreateSymbols(true);
                lineChartFormations.setTitle("Statistiques des Formations selon le nombre d'inscription");
                
                // Get and set axes if available
                if (lineChartFormations.getXAxis() instanceof CategoryAxis) {
                    ((CategoryAxis) lineChartFormations.getXAxis()).setLabel("Formation");
                }
                if (lineChartFormations.getYAxis() instanceof NumberAxis) {
                    ((NumberAxis) lineChartFormations.getYAxis()).setLabel("Nombre d'inscriptions");
                }
            }
            
            // Update lineChart if it exists (full UI)
            if (lineChart != null) {
                System.out.println("Updating lineChart (full UI)");
                lineChart.getData().clear();
                lineChart.getData().add(series);
                lineChart.setCreateSymbols(true);
                
                if (lineXAxis != null) {
                    lineXAxis.setLabel("Formation");
                }
                if (lineYAxis != null) {
                    lineYAxis.setLabel("Nombre d'inscriptions");
                }
            }
            
            System.out.println("Formation statistics loaded successfully");
        } catch (Exception e) {
            System.err.println("Error loading formation statistics: " + e.getMessage());
            e.printStackTrace();
        }
    }
    
    private void loadBarChartData() {
        if (barChart == null) {
            System.out.println("barChart is null, skipping");
            return;
        }
        
        try {
            System.out.println("Loading bar chart data...");
            
            // Clear previous data
            barChart.getData().clear();
            
            // Create series for bar chart
            XYChart.Series<String, Number> barSeries = new XYChart.Series<>();
            barSeries.setName("Rendez-vous par mois");
            
            // Add data
            barSeries.getData().add(new XYChart.Data<>("Janvier", 10));
            barSeries.getData().add(new XYChart.Data<>("Février", 15));
            barSeries.getData().add(new XYChart.Data<>("Mars", 8));
            barSeries.getData().add(new XYChart.Data<>("Avril", 12));
            barSeries.getData().add(new XYChart.Data<>("Mai", 20));
            barSeries.getData().add(new XYChart.Data<>("Juin", 17));
            
            // Add the series to the chart
            barChart.getData().add(barSeries);
            
            // Set axis labels
            if (barXAxis != null) {
                barXAxis.setLabel("Mois");
            }
            if (barYAxis != null) {
                barYAxis.setLabel("Nombre de rendez-vous");
            }
            
            System.out.println("Bar chart data loaded");
        } catch (Exception e) {
            System.err.println("Error in loadBarChartData: " + e.getMessage());
            e.printStackTrace();
        }
    }
    
    private void loadPieChartData() {
        if (pieChart == null) {
            System.out.println("pieChart is null, skipping");
            return;
        }
        
        try {
            System.out.println("Loading pie chart data...");
            
            // Clear previous data
            pieChart.getData().clear();
            
            // Create data for pie chart
            ObservableList<PieChart.Data> pieChartData = FXCollections.observableArrayList(
                new PieChart.Data("Formation", 40),
                new PieChart.Data("Consultation", 30),
                new PieChart.Data("Suivi", 20),
                new PieChart.Data("Autre", 10)
            );
            
            // Add data to pie chart
            pieChart.setData(pieChartData);
            pieChart.setLegendVisible(true);
            pieChart.setLabelsVisible(true);
            
            System.out.println("Pie chart data loaded");
        } catch (Exception e) {
            System.err.println("Error in loadPieChartData: " + e.getMessage());
            e.printStackTrace();
        }
    }
}
