using System.Windows;
using System.Windows.Input;

namespace BOS_App
{
    public partial class ConfigMenuWindow : Window
    {
        public ConfigMenuWindow()
        {
            InitializeComponent();
        }

        // 1. Kliknięcie w "Urządzenia peryferyjne"
        private void BtnDevices_Click(object sender, RoutedEventArgs e)
        {
            // Na razie tylko komunikat, bo nie mamy jeszcze tego okna
            MessageBox.Show("Konfiguracja drukarek, skanerów i terminali płatniczych.\n(Moduł w budowie)", "Urządzenia", MessageBoxButton.OK, MessageBoxImage.Information);
        }

        // 2. Kliknięcie w "Zarządzanie pracownikami"
        private void BtnEmployees_Click(object sender, RoutedEventArgs e)
        {
            // Otwieramy okno dodawania pracownika, które zrobiliśmy wcześniej
            AddEmployeeWindow employeeWindow = new AddEmployeeWindow();
            employeeWindow.Owner = this;
            
            // Ukrywamy na chwilę menu konfiguracji
            this.Hide();

            employeeWindow.ShowDialog();

            // Po zamknięciu okna pracowników, pokazujemy z powrotem menu konfiguracji
            this.Show();
        }

        // Powrót do menu głównego
        private void BtnBack_Click(object sender, RoutedEventArgs e)
        {
            this.Close();
        }

        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.Escape)
            {
                this.Close();
            }
        }
    }
}