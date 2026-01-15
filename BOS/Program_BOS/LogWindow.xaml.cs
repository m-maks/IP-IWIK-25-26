using Program_BOS.services;
using System.Net.Http;
using System.Windows;
using System.Windows.Input;

namespace BOS_App
{
    public partial class LoginWindow : Window
    {
        private static readonly HttpClient _http = new HttpClient();
        private readonly ApiClient _api;

        public LoginWindow()
        {
            InitializeComponent();
            txtLogin.Focus();

            _api = new ApiClient(_http);
        }

        private async void BtnLogin_Click(object sender, RoutedEventArgs e)
        {
            string email = txtLogin.Text.Trim();
            string password = txtPassword.Password;

            if (string.IsNullOrWhiteSpace(email) || string.IsNullOrWhiteSpace(password))
            {
                MessageBox.Show("Podaj email i hasło.", "Błąd", MessageBoxButton.OK, MessageBoxImage.Warning);
                return;
            }

            try
            {
                var auth = await _api.FranchiseeLoginAsync(email, password);

                SessionContext.Token = auth.token;
                SessionContext.LoggedUser = auth.user;
                SessionContext.Stations = auth.stations ?? new();

                // wybierz domyślną stację (pierwsza)
                SessionContext.SelectedStation = SessionContext.Stations.FirstOrDefault();

                var main = new MainWindow();
                main.Show();
                this.Close();
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message, "Błąd logowania", MessageBoxButton.OK, MessageBoxImage.Error);
                txtPassword.Clear();
                txtPassword.Focus();
            }
        }

        private void BtnExit_Click(object sender, RoutedEventArgs e)
        {
            Application.Current.Shutdown();
        }

        private void BtnKey_Click(object sender, RoutedEventArgs e)
        {
            MessageBox.Show("Logowanie kartą/kluczem – moduł w budowie.", "Info",
                MessageBoxButton.OK, MessageBoxImage.Information);
        }

        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.Escape)
            {
                Application.Current.Shutdown();
            }
        }
    }
}