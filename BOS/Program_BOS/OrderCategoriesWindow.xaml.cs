using System.Windows;
using System.Windows.Input;
using System.Windows.Media;

namespace BOS_App
{
    public partial class OrderCategoriesWindow : Window
    {
        private string _currentMode;

        // Konstruktor przyjmuje ID trybu (np. "GC" lub "GA")
        public OrderCategoriesWindow(string mode)
        {
            InitializeComponent();
            _currentMode = mode;
            SetupView();
        }

        private void SetupView()
        {
            if (_currentMode == "GA") // GA = Zapotrzebowanie Awaryjne
            {
                TxtTitle.Text = "ZAPOTRZEBOWANIE AWARYJNE";
                TxtTitle.Foreground = Brushes.Red;
                
                TxtInfo.Text = "Priorytet: WYSOKI. Czas oczekiwania: < 6h.";
                TxtInfo.Foreground = Brushes.Red;
                TxtInfo.FontWeight = FontWeights.Bold;

                // Ukrywamy inne kategorie, zostawiamy tylko paliwo
                BtnPapierosy.Visibility = Visibility.Collapsed;
                BtnChemia.Visibility = Visibility.Collapsed;
                BtnAlkohol.Visibility = Visibility.Collapsed;
                BtnGastro.Visibility = Visibility.Collapsed;
                
                // Ukrywamy placeholder
                Placeholder.Visibility = Visibility.Collapsed;
            }
            else // GC = Zapotrzebowanie Systemowe (i inne)
            {
                TxtTitle.Text = "Zapotrzebowanie Centralne (Systemowe)";
                TxtInfo.Text = "Standardowy czas realizacji. Wybierz grupę asortymentową.";
            }
        }

        private void BtnCategory_Click(object sender, RoutedEventArgs e)
        {
            // Pobieramy tekst z klikniętego przycisku
            var btn = sender as System.Windows.Controls.Button;
            string kategoria = btn.Content.ToString();

            MessageBox.Show($"Otwieram formularz zamawiania dla: {kategoria}\nTryb: {_currentMode}", "Wybór", MessageBoxButton.OK, MessageBoxImage.Information);
            
            // Tutaj w przyszłości otworzysz okno wpisywania ilości
        }

        private void BtnBack_Click(object sender, RoutedEventArgs e)
        {
            // Ustawiamy wynik na false (oznacza: powrót, nic nie zrobiono)
            this.DialogResult = false; 
            // To automatycznie zamknie okno
        }

        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.Escape)
            {
                // To samo co przycisk powrót
                this.DialogResult = false;
            }
        }
    }
}