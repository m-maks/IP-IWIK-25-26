using Program_BOS.services;
using System;
using System.Net.Http;
using System.Windows;
using System.Windows.Threading;

namespace BOS_App
{
    public partial class MainWindow : Window
    {
        private static readonly HttpClient _http = new HttpClient();
        private readonly ApiClient _api = new ApiClient(_http);

        public MainWindow()
        {
            InitializeComponent();
            StartClock();
        }

        // Uruchomienie zegara na pasku statusu
        private void StartClock()
        {
            DispatcherTimer timer = new DispatcherTimer();
            timer.Interval = TimeSpan.FromSeconds(1);
            timer.Tick += (s, e) =>
            {
                
                
            };
            timer.Start();
        }
        private void BtnZapotrzebowania_Click(object sender, RoutedEventArgs e)
        {
            RequestSelectionWindow window = new RequestSelectionWindow();
            window.Owner = this; 
    
            
            bool? wynik = window.ShowDialog();

            
        }
        // Obsługa przycisku KONIEC
        private void BtnExit_Click(object sender, RoutedEventArgs e)
        {
            // Możesz tu dodać pytanie "Czy na pewno chcesz zamknąć?"
            Application.Current.Shutdown();
        }
        
        private void BtnMagazyn_Click(object sender, RoutedEventArgs e)
        {
            WarehouseWindow warehouse = new WarehouseWindow();
            warehouse.Owner = this;
            warehouse.ShowDialog();
        }
        private void BtnKonfiguracja_Click(object sender, RoutedEventArgs e)
        {
            // ZMIANA: Teraz otwieramy menu konfiguracji, a nie od razu pracownika
            ConfigMenuWindow configMenu = new ConfigMenuWindow();
            configMenu.Owner = this;
    
            // Otwieramy jako dialog (blokuje okno główne)
            configMenu.ShowDialog();
        }
        // Obsługa przycisku MINIMALIZUJ
        private void BtnMinimize_Click(object sender, RoutedEventArgs e)
        {
            this.WindowState = WindowState.Minimized;
        }

        private async void BtnLogout_Click(object sender, RoutedEventArgs e)
        {
            try
            {
                await _api.LogoutAsync();
            }
            catch { /* ignore */ }

            SessionContext.Clear();

            var login = new LoginWindow();
            Application.Current.MainWindow = login;
            login.Show();

            this.Close();
        }
    }
}