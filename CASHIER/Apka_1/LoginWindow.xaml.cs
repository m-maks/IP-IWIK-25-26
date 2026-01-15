using System.Net.Http;
using System.Text;
using System.Text.Json;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Media;

namespace Apka_1
{
    public class EmployeeLoginRequestDto
    {
        public int employee_id { get; set; }
        public int station_id { get; set; }
        public string password { get; set; }
    }

    public class AuthUserDto
    {
        public int id { get; set; }
        public string email { get; set; }
        public int role { get; set; }
        public string name { get; set; }
        public string lastName { get; set; }

        public override string ToString()
        {
            return $"{id} | {name} {lastName} ({email}), rola: {role}";
        }
    }

    public class AuthStationDto
    {
        public int id { get; set; }
        public object address { get; set; }
    }

    public class AuthResponseDto
    {
        public string message { get; set; }
        public string token { get; set; }
        public string token_type { get; set; }
        public AuthUserDto user { get; set; }
        public AuthStationDto station { get; set; }
    }


    public partial class LoginWindow : Window
    {
        private const string ApiBaseUrl = "https://markow.pl/mkspetrol/api";
        private const int StationId = 3; // ID stacji, na której działa ta kasa

        private static readonly HttpClient _httpClient = new HttpClient();

        private Control _focusedControl;

        public LoginWindow()
        {
            InitializeComponent();

            _focusedControl = txtLogin;
            txtLogin.Focus();

            txtLogin.GotFocus += (s, e) => { 
                _focusedControl = txtLogin;
                ResetBorders(); 
            };
            txtPassword.GotFocus += (s, e) => { 
                _focusedControl = txtPassword;
                ResetBorders();
            };
        }

        private void BtnExit_Click(object sender, RoutedEventArgs e)
        {
            Application.Current.Shutdown();
        }

        private async void BtnLogin_Click(object sender, RoutedEventArgs e)
        {
            ResetBorders();

            string login = txtLogin.Text?.Trim();
            string password = txtPassword.Password;

            if (string.IsNullOrWhiteSpace(login) || string.IsNullOrWhiteSpace(password))
            {
                MarkError("Uzupełnij login i hasło.");
                return;
            }

            if (!int.TryParse(login, out int employeeId))
            {
                MarkError("Login musi być numerem ID pracownika.");
                return;
            }

            try
            {
                var requestDto = new EmployeeLoginRequestDto
                {
                    employee_id = employeeId,
                    station_id = StationId,
                    password = password
                };

                string json = JsonSerializer.Serialize(requestDto);
                var content = new StringContent(json, Encoding.UTF8, "application/json");

                var response = await _httpClient.PostAsync($"{ApiBaseUrl}/auth/employee/login", content);

                if (!response.IsSuccessStatusCode)
                {
                    // np. 401, 404, 422 – błąd logowania
                    MarkError("Nieprawidłowe dane logowania.");
                    return;
                }

                string responseJson = await response.Content.ReadAsStringAsync();

                var options = new JsonSerializerOptions
                {
                    PropertyNameCaseInsensitive = true
                };
                var authResponse = JsonSerializer.Deserialize<AuthResponseDto>(responseJson, options);

                if (authResponse == null || string.IsNullOrWhiteSpace(authResponse.token))
                {
                    MarkError("Błąd logowania (brak tokena).");
                    return;
                }

                SessionContext.Token = authResponse.token;
                SessionContext.ApiBaseUrl = ApiBaseUrl;
                SessionContext.LoggedUser = authResponse.user;
                SessionContext.Station = authResponse.station;

                var u = authResponse.user;

                this.DialogResult = true;
            }
            catch (Exception ex)
            {
                // na start po prostu pokaż błąd ogólny
                MarkError("Błąd połączenia z serwerem. " + ex.Message);
                // możesz zalogować ex.Message do logów
            }
        }


        private void MarkError(string message)
        {
            txtLogin.BorderBrush = Brushes.Red;
            txtLogin.BorderThickness = new Thickness(2);
            txtPassword.BorderBrush = Brushes.Red;
            txtPassword.BorderThickness = new Thickness(2);

            MessageBox.Show(message, "Błąd logowania", MessageBoxButton.OK, MessageBoxImage.Error);
            txtPassword.Password = "";
            txtPassword.Focus();
        }

        private void ResetBorders()
        {
            txtLogin.BorderBrush = Brushes.Gray;
            txtLogin.BorderThickness = new Thickness(1);
            txtPassword.BorderBrush = Brushes.Gray;
            txtPassword.BorderThickness = new Thickness(1);
        }


        private void Key_Click(object sender, RoutedEventArgs e)
        {
            var button = sender as Button;
            if (button == null) return;

            string content = button.Content?.ToString();
            string tag = button.Tag?.ToString();

            if (_focusedControl == null) _focusedControl = txtLogin;

            if (tag == "Backspace") RemoveLastChar();
            else if (tag == "Space") AppendChar(" ");
            else if (tag == "Enter") BtnLogin_Click(null, null);
            else if (content == "Tab")
            {
                if (_focusedControl == txtLogin)
                {
                    txtPassword.Focus();
                    _focusedControl = txtPassword;
                }
                else
                {
                    txtLogin.Focus();
                    _focusedControl = txtLogin;
                }
            }
            else if (content != null && content.Length == 1) AppendChar(content);
        }

        private void AppendChar(string letter)
        {
            if (_focusedControl is TextBox tb)
            {
                int caretIndex = tb.CaretIndex;
                tb.Text = tb.Text.Insert(caretIndex, letter);
                tb.CaretIndex = caretIndex + 1;
            }
            else if (_focusedControl is PasswordBox pb) pb.Password += letter;
        }

        private void RemoveLastChar()
        {
            if (_focusedControl is TextBox tb)
            {
                if (tb.Text.Length > 0 && tb.CaretIndex > 0)
                {
                    int caretIndex = tb.CaretIndex;
                    tb.Text = tb.Text.Remove(caretIndex - 1, 1);
                    tb.CaretIndex = caretIndex - 1;
                }
            }
            else if (_focusedControl is PasswordBox pb)
            {
                if (pb.Password.Length > 0) pb.Password = pb.Password.Substring(0, pb.Password.Length - 1);
            }
        }
    }
}