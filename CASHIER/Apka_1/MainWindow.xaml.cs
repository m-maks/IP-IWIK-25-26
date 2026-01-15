using System.Collections.ObjectModel;
using System.Net.Http;
using System.Net.Http.Headers;
using System.Text;
using System.Text.Json;
using System.Text.Json.Serialization;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Input;
using System.Windows.Threading;

namespace Apka_1
{
    public class ProductDto
    {
        public int id { get; set; }
        public string ean_code { get; set; }
        public string name { get; set; }
    }

    public class StationProductDto
    {
        public int id { get; set; }
        public int station_id { get; set; }
        public int product_id { get; set; }
        public double stock_quantity { get; set; }
        public double price { get; set; }
        public ProductDto product { get; set; }
    }

    public class CartItem
    {
        public int ProductId { get; set; }

        public string Name { get; set; }
        public double UnitPrice { get; set; }
        public double Quantity { get; set; } = 1;

        public string UnitPriceString => UnitPrice.ToString("0.00");
        public string QuantityAndPrice => $"{Quantity} x {UnitPrice:0.00}";
        public double Total => UnitPrice * Quantity;
        public string TotalPriceString => Total.ToString("0.00");
    }

    public class SaleItemRequestDto
    {
        public int product_id { get; set; }
        public double quantity { get; set; }
    }

    public class CreateSaleRequestDto
    {
        public int station_id { get; set; }
        public string payment_type { get; set; }
        public int? company_id { get; set; } = null;
        public List<SaleItemRequestDto> items { get; set; }
    }


    /// <summary>
    /// Logika interakcji dla klasy MainWindow.xaml
    /// </summary>
    public partial class MainWindow : Window
    {
        private readonly ObservableCollection<CartItem> _cartItems = new ObservableCollection<CartItem>();
        private static readonly HttpClient _httpClient = new HttpClient();
        private DispatcherTimer _clockTimer;
        private readonly ObservableCollection<DispenserViewModel> _dispensers =
        new ObservableCollection<DispenserViewModel>();

        private DispatcherTimer _fuelSimulationTimer;

        public MainWindow()
        {
            InitializeComponent();

            CartItemsList.ItemsSource = _cartItems;


            SetCashierDetails();
            InitClock();

            // ustaw nagłówek Authorization dla wszystkich requestów
            if (!string.IsNullOrWhiteSpace(SessionContext.Token))
            {
                _httpClient.DefaultRequestHeaders.Authorization =
                    new AuthenticationHeaderValue("Bearer", SessionContext.Token);
            }

            Loaded += async (s, e) =>
            {
                await InitDispensersAsync();
                InitFuelSimulation();
                FocusScanner();
            };
        }

        protected override void OnActivated(EventArgs e)
        {
            base.OnActivated(e);
            FocusScanner();
        }

        #region fuel dispensers simulation

        private async Task LoadFuelPricesFromApiAsync()
        {
            int stationId = SessionContext.Station?.id ?? 1;
            string url = $"{SessionContext.ApiBaseUrl}/cashier/stations/{stationId}/gas-products";

            var response = await _httpClient.GetAsync(url);
            if (!response.IsSuccessStatusCode) return;

            string json = await response.Content.ReadAsStringAsync();


            var options = new JsonSerializerOptions
            {
                PropertyNameCaseInsensitive = true,
                NumberHandling = JsonNumberHandling.AllowReadingFromString
            };


            var products = JsonSerializer.Deserialize<List<StationProductDto>>(json, options);
            if (products == null) return;

            foreach (var d in _dispensers)
            {
                string key = (d.FuelName ?? "").Trim().ToUpperInvariant();

                var match = products.FirstOrDefault(p =>
                    (p.product?.name ?? "").Trim().ToUpperInvariant() == key
                );

                if (match != null)
                {
                    d.ProductId = match.product.id;
                    d.PricePerLiter = (double)match.price;
                }
            }

            DispensersItemsControl.Items.Refresh();
        }

        private async Task InitDispensersAsync()
        {
            _dispensers.Clear();

            _dispensers.Add(new DispenserViewModel { Id = 1, Label = "1", FuelName = "PB95", BackgroundColor = "#2EAC31" });
            _dispensers.Add(new DispenserViewModel { Id = 2, Label = "2", FuelName = "PB98", BackgroundColor = "#C52121" });
            _dispensers.Add(new DispenserViewModel { Id = 3, Label = "3", FuelName = "ON", BackgroundColor = "#9027A5" });
            _dispensers.Add(new DispenserViewModel { Id = 4, Label = "4", FuelName = "LPG", BackgroundColor = "#176DDE" });

            _dispensers.Add(new DispenserViewModel { Id = 5, Label = "5", FuelName = "PB95", BackgroundColor = "#2EAC31" });
            _dispensers.Add(new DispenserViewModel { Id = 6, Label = "6", FuelName = "PB98", BackgroundColor = "#C52121" });
            _dispensers.Add(new DispenserViewModel { Id = 7, Label = "7", FuelName = "ON", BackgroundColor = "#9027A5" });
            _dispensers.Add(new DispenserViewModel { Id = 8, Label = "8", FuelName = "LPG", BackgroundColor = "#176DDE" });

            // reset stanu startowego
            foreach (var d in _dispensers)
            {
                d.Liters = 0;
                d.IsFueling = false;
                d.IsLocked = false;
                d.ProductId = 0;
                d.PricePerLiter = 0;
            }

            DispensersItemsControl.ItemsSource = _dispensers;

            await LoadFuelPricesFromApiAsync();
        }



        private void InitFuelSimulation()
        {
            _fuelSimulationTimer = new DispatcherTimer();
            _fuelSimulationTimer.Interval = TimeSpan.FromSeconds(10); // co 10 sekund coś się wydarzy
            _fuelSimulationTimer.Tick += (s, e) => SimulateRandomFueling();
            _fuelSimulationTimer.Start();
        }

        private readonly Random _rnd = new Random();

        private void SimulateRandomFueling()
        {
            if (_dispensers.Count == 0) return;

            // wybierz losowy dystrybutor, który nie jest w trakcie tankowania i nie jest zablokowany
            var freeDispensers = _dispensers
                .Where(d => !d.IsFueling && !d.IsLocked && d.PricePerLiter > 0 && d.ProductId > 0)
                .ToList();

            if (!freeDispensers.Any()) return;

            var d = freeDispensers[_rnd.Next(freeDispensers.Count)];

            // start "tankowania"
            d.IsFueling = true;
            d.Liters = 0;

            // tu możesz zrobić prostszą symulację: od razu nadanie ilości i "zamknięcie" dystrybutora
            // albo bardziej fancy: timer per dystrybutor, który zwiększa litry w czasie.
            // Na start: natychmiastowe zatankowanie losowej ilości:

            double liters = Math.Round(_rnd.NextDouble() * 40 + 5, 3); // 5 - 45 litrów
            d.Liters = liters;
            d.IsFueling = false;
            d.IsLocked = true;

            // odśwież ItemsControl (bo używasz prostego modelu bez INotifyPropertyChanged)
            DispensersItemsControl.Items.Refresh();
        }

        private void Dispenser_Click(object sender, MouseButtonEventArgs e)
        {
            if (sender is Border border && border.DataContext is DispenserViewModel d)
            {
                // tylko jeśli dystrybutor ma paliwo i jest "zablokowany" (gotowy do skasowania)
                if (!d.IsLocked || d.Liters <= 0)
                {
                    MessageBox.Show("Dystrybutor nie ma gotowego tankowania.", "Informacja",
                        MessageBoxButton.OK, MessageBoxImage.Information);

                    FocusScanner();
                    return;
                }

                // sprawdź, czy taki produkt paliwowy już jest w koszyku (jako pozycja fuel)
                var existing = _cartItems.FirstOrDefault(ci => ci.ProductId == d.ProductId && ci.UnitPrice == (double)d.PricePerLiter);

                if (existing != null)
                {
                    existing.Quantity += (double)d.Liters;
                    CartItemsList.Items.Refresh();
                }
                else
                {
                    _cartItems.Add(new CartItem
                    {
                        ProductId = d.ProductId,
                        Name = d.FuelName,
                        UnitPrice = (double)d.PricePerLiter,
                        Quantity = (double)d.Liters
                    });
                }

                RecalculateTotals();

                // po dodaniu do koszyka dystrybutor z powrotem "pusty"
                d.Liters = 0;
                d.IsLocked = false;
                d.IsFueling = false;
                DispensersItemsControl.Items.Refresh();

                FocusScanner();
            }
        }

        private void ResetDispensers()
        {
            foreach (var d in _dispensers)
            {
                d.Liters = 0;
                d.IsLocked = false;
                d.IsFueling = false;
            }
            DispensersItemsControl.Items.Refresh();
        }


        #endregion


        #region Barcode Scanning and Product Adding
        private void FocusScanner()
        {
            Dispatcher.BeginInvoke(new Action(() =>
            {
                if (BarcodeTextBox != null)
                {
                    Keyboard.Focus(BarcodeTextBox);
                }
            }), DispatcherPriority.Background);
        }

        private async void BarcodeTextBox_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.Enter)
            {
                string ean = BarcodeTextBox.Text.Trim();
                BarcodeTextBox.Clear();

                if (string.IsNullOrEmpty(ean))
                    return;

                //MessageBox.Show($"Skanowany EAN: {ean}");
                await AddProductByEanAsync(ean);

                // po dodaniu produktu znowu fokus na EAN
                BarcodeTextBox.Focus();
            }
        }

        private async Task AddProductByEanAsync(string ean)
        {
            try
            {
                int stationId = SessionContext.Station?.id ?? 1; // fallback, jeśli coś nie ustawi stacji

                // GET /api/cashier/stations/{station}/product-by-ean?ean=...
                string url = $"{SessionContext.ApiBaseUrl}/cashier/stations/{stationId}/product-by-ean?ean={Uri.EscapeDataString(ean)}";

                var response = await _httpClient.GetAsync(url);

                if (!response.IsSuccessStatusCode)
                {
                    MessageBox.Show("Produkt o podanym kodzie EAN nie został znaleziony.", "Brak produktu",
                        MessageBoxButton.OK, MessageBoxImage.Warning);
                    return;
                }

                string json = await response.Content.ReadAsStringAsync();

                var options = new JsonSerializerOptions
                {
                    PropertyNameCaseInsensitive = true,
                    NumberHandling = JsonNumberHandling.AllowReadingFromString
                };

                var stationProduct = JsonSerializer.Deserialize<StationProductDto>(json, options);

                if (stationProduct == null || stationProduct.product == null)
                {
                    MessageBox.Show("Niepoprawna odpowiedź z API.", "Błąd", MessageBoxButton.OK, MessageBoxImage.Error);
                    return;
                }

                var existing = _cartItems.FirstOrDefault(ci => ci.ProductId == stationProduct.product.id &&
                                                ci.UnitPrice == stationProduct.price);

                if (existing != null)
                {
                    existing.Quantity += 1;
                    CartItemsList.Items.Refresh();
                }
                else
                {
                    _cartItems.Add(new CartItem
                    {
                        ProductId = stationProduct.product.id,
                        Name = stationProduct.product.name,
                        UnitPrice = stationProduct.price,
                        Quantity = 1
                    });
                }
                RecalculateTotals();
            }
            catch (Exception ex)
            {
                MessageBox.Show("Błąd połączenia z API:\n" + ex.Message, "Błąd", MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private void RecalculateTotals()
        {
            double total = _cartItems.Sum(ci => ci.Total);

            totalValueText.Text = total.ToString("0.00");
            toPayText.Text = total.ToString("0.00");
        }
        #endregion

        #region Cashier Details and Clock
        private void SetCashierDetails()
        {
            var user = SessionContext.LoggedUser;

            if (user == null)
            {
                cashierDetailsLabel.Text = "Kasjer: (brak danych)";
                return;
            }

            // jeśli w DTO masz name + lastName:
            string fullName = $"{user.name} {user.lastName}".Trim();

            cashierDetailsLabel.Text = $"Kasjer: {user.id} | {fullName}";
        }

        private void InitClock()
        {
            _clockTimer = new DispatcherTimer();
            _clockTimer.Interval = TimeSpan.FromSeconds(1);
            _clockTimer.Tick += (s, e) =>
            {
                currentTimeLabel.Text = DateTime.Now.ToString("dd.MM.yyyy HH:mm:ss");
            };
            _clockTimer.Start();

            // Ustaw od razu aktualny czas, żeby nie czekać 1 sekundy:
            currentTimeLabel.Text = DateTime.Now.ToString("dd.MM.yyyy HH:mm:ss");
        }
        #endregion

        // --- OBSŁUGA PRZYCISKU GOTÓWKA ---
        private async void BtnCash_Click(object sender, RoutedEventArgs e)
        {
            double kwotaDoZaplaty = _cartItems.Sum(ci => ci.Total);

            var oknoGotowka = new CashPaymentWindow(kwotaDoZaplaty)
            {
                Owner = this
            };

            bool? wynik = oknoGotowka.ShowDialog();

            if (wynik == true)
            {
                var success = await CreateSaleAsync("cash");

                if (success)
                {
                    MessageBox.Show("Płatność gotówką przyjęta!", "Sukces",
                        MessageBoxButton.OK, MessageBoxImage.Information);

                    _cartItems.Clear();
                    RecalculateTotals();
                    BarcodeTextBox.Focus();
                }
            }
        }



        // --- OBSŁUGA PRZYCISKU KARTA ---
        private async void BtnCard_Click(object sender, RoutedEventArgs e)
        {
            double kwotaDoZaplaty = _cartItems.Sum(ci => ci.Total);

            var oknoKarta = new CardPaymentWindow(kwotaDoZaplaty);
            oknoKarta.Owner = this;

            bool? wynik = oknoKarta.ShowDialog();

            if (wynik == true)
            {
                var success = await CreateSaleAsync("card");

                if (success)
                {
                    MessageBox.Show("Płatność kartą/BLIK zaakceptowana!", "Sukces",
                        MessageBoxButton.OK, MessageBoxImage.Information);

                    _cartItems.Clear();
                    RecalculateTotals();
                    BarcodeTextBox.Focus();
                }
            }
        }


        private async Task<bool> CreateSaleAsync(string paymentType)
        {
            if (_cartItems.Count == 0)
            {
                MessageBox.Show("Koszyk jest pusty.", "Błąd", MessageBoxButton.OK, MessageBoxImage.Warning);
                return false;
            }

            int stationId = SessionContext.Station?.id ?? 1;

            var request = new CreateSaleRequestDto
            {
                station_id = stationId,
                payment_type = paymentType,   // "cash" lub "card"
                items = _cartItems.Select(ci => new SaleItemRequestDto
                {
                    product_id = ci.ProductId,
                    quantity = ci.Quantity
                }).ToList()
            };

            var options = new JsonSerializerOptions
            {
                PropertyNamingPolicy = null,                 // NIE zmieniamy nazw pól (zostają snake_case)
                DefaultIgnoreCondition = JsonIgnoreCondition.WhenWritingNull
            };

            string json = JsonSerializer.Serialize(request, options);
            var content = new StringContent(json, Encoding.UTF8, "application/json");

            // nagłówek Authorization powinien być ustawiony w konstruktorze MainWindow,
            // ale dla pewności:
            if (!string.IsNullOrWhiteSpace(SessionContext.Token))
            {
                _httpClient.DefaultRequestHeaders.Authorization =
                    new AuthenticationHeaderValue("Bearer", SessionContext.Token);
            }

            try
            {
                string url = $"{SessionContext.ApiBaseUrl}/cashier/sales";
                var response = await _httpClient.PostAsync(url, content);

                if (!response.IsSuccessStatusCode)
                {
                    string body = await response.Content.ReadAsStringAsync();
                    MessageBox.Show($"Nie udało się utworzyć sprzedaży.\nStatus: {(int)response.StatusCode}\n{body}",
                        "Błąd", MessageBoxButton.OK, MessageBoxImage.Error);
                    return false;
                }

                // (opcjonalnie) możesz zdeserializować paragon z odpowiedzi
                // string respJson = await response.Content.ReadAsStringAsync();

                return true;
            }
            catch (Exception ex)
            {
                MessageBox.Show("Błąd połączenia z API przy tworzeniu sprzedaży:\n" + ex.Message,
                    "Błąd", MessageBoxButton.OK, MessageBoxImage.Error);
                return false;
            }
        }

        private void BtnClear_Click(object sender, RoutedEventArgs e)
        {
            // Czyszczenie koszyka
            _cartItems.Clear();

            // Resetowanie sumy
            RecalculateTotals();
        }


        private void BtnLogout_Click(object sender, RoutedEventArgs e)
        {
            // Wyczyszczenie danych sesji (np. tokena i użytkownika)
            SessionContext.Token = null;
            SessionContext.LoggedUser = null;
            SessionContext.Station = null;

            // Przekierowanie do ekranu logowania
            var loginWindow = new LoginWindow();
            loginWindow.Show();

            // Zamknij główne okno
            this.Close();
        }


    }
}