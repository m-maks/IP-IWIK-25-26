using System.Collections.Generic;
using System.Windows;
using System.Windows.Input;

namespace BOS_App
{
    // Prosta klasa do przechowywania danych wiersza
    public class RequestType
    {
        public string Id { get; set; }
        public string Name { get; set; }
    }

    public partial class RequestSelectionWindow : Window
    {
        public RequestSelectionWindow()
        {
            InitializeComponent();
            LoadData();
        }

        private void LoadData()
        {
            // Dane przepisane ze zdjęcia
            var items = new List<RequestType>
            {
                new RequestType { Id = "GC",  Name = "Zapotrzebowanie centralne (systemowe)" },
                new RequestType { Id = "GA",  Name = "Zapotrzebowanie centralne (awaryjne)" },
                new RequestType { Id = "GL",  Name = "Zapotrzebowanie lokalne (van-selling)" },
                new RequestType { Id = "01",  Name = "Zaopatrz.na Mat.Ekspl.i Środki Czyst." },
                new RequestType { Id = "GN",  Name = "Zapotrzebowanie na nośniki reklamowe" },
                new RequestType { Id = "RN",  Name = "Zamówienie na nadwyżki" },
                new RequestType { Id = "RNR", Name = "Zam. zwrotu bez referencji do dostawy" },
                new RequestType { Id = "RWR", Name = "Zam. zwrotu z referencją do dostawy" }
            };

            GridRequests.ItemsSource = items;
            
            // Zaznacz pierwszy element domyślnie
            if (items.Count > 0) GridRequests.SelectedIndex = 0;
        }

        // Obsługa przycisku "Wybierz"
        // W pliku RequestSelectionWindow.xaml.cs

        private void BtnSelect_Click(object sender, RoutedEventArgs e)
        {
            if (GridRequests.SelectedItem is RequestType selected)
            {
                if (selected.Id == "GC" || selected.Id == "GA")
                {
                    OrderCategoriesWindow categoriesWindow = new OrderCategoriesWindow(selected.Id);
                    categoriesWindow.Owner = this;
            
                    // 1. Ukrywamy obecne okno (listę)
                    this.Hide(); 
            
                    // 2. Otwieramy okno kategorii i CZEKAMY na wynik
                    bool? wynik = categoriesWindow.ShowDialog();

                    // 3. SPRAWDZAMY WYNIK:
                    if (wynik == true)
                    {
                        // Jeśli w tamtym oknie zatwierdzono zamówienie -> zamykamy też to okno
                        this.DialogResult = true; 
                    }
                    else
                    {
                        // Jeśli tam wciśnięto ESC (wynik false lub null) -> POKAZUJEMY Z POWROTEM TO OKNO
                        this.Show(); 
                    }
                }
                else
                {
                    MessageBox.Show($"Wybrano: {selected.Name} (Funkcja w budowie)", "Info", MessageBoxButton.OK, MessageBoxImage.Information);
                }
            }
            else
            {
                MessageBox.Show("Proszę zaznaczyć pozycję na liście.", "Błąd", MessageBoxButton.OK, MessageBoxImage.Warning);
            }
        }

        // Obsługa przycisku "Zrezygnuj"
        // Obsługa przycisku "Zrezygnuj"
        private void BtnCancel_Click(object sender, RoutedEventArgs e)
        {
            // Ustawienie DialogResult na false oznacza "Anulowano".
            // To automatycznie zamyka okno i wraca do MainWindow.
            // NIE używaj tu Application.Current.Shutdown()!
            this.DialogResult = false; 
        }

// Obsługa klawiszy (F1, F12, ESC)
        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.F1)
            {
                BtnSelect_Click(null, null);
            }
            else if (e.Key == Key.F12 || e.Key == Key.Escape)
            {
                // Klawisz F12 i Escape działają tak samo jak przycisk "Zrezygnuj"
                // Czyli zamykają okno, ale NIE wyłączają programu
                this.DialogResult = false;
            }
        }
    }
}