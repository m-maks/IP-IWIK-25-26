using System.Windows;
using System.Windows.Input;

namespace BOS_App
{
    public partial class AddEmployeeWindow : Window
    {
        public AddEmployeeWindow()
        {
            InitializeComponent();
            // Ustawiamy kursor od razu w polu Imię
            txtImie.Focus();
        }

        // Obsługa przycisku ZAPISZ (F1)
        private void BtnSave_Click(object sender, RoutedEventArgs e)
        {
            // Prosta walidacja
            if (string.IsNullOrWhiteSpace(txtImie.Text) || 
                string.IsNullOrWhiteSpace(txtNazwisko.Text) ||
                string.IsNullOrWhiteSpace(txtHaslo.Password))
            {
                MessageBox.Show("Proszę uzupełnić wszystkie wymagane pola!", "Błąd zapisu", MessageBoxButton.OK, MessageBoxImage.Warning);
                return;
            }

            // Tutaj normalnie byłby kod zapisujący do bazy danych
            string stanowisko = cmbStanowisko.Text;
            MessageBox.Show($"Pracownik {txtImie.Text} {txtNazwisko.Text} ({stanowisko}) został dodany.", "Sukces", MessageBoxButton.OK, MessageBoxImage.Information);

            this.DialogResult = true; // Zamyka okno i zwraca sukces
        }

        // Obsługa przycisku ANULUJ (F12)
        private void BtnCancel_Click(object sender, RoutedEventArgs e)
        {
            this.DialogResult = false;
        }

        // Obsługa klawiatury (F1 / F12 / Escape)
        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.F1)
            {
                BtnSave_Click(null, null);
            }
            else if (e.Key == Key.F12 || e.Key == Key.Escape)
            {
                BtnCancel_Click(null, null);
            }
        }
    }
}