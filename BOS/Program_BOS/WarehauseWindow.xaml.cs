using Program_BOS.services;
using System.Collections.Generic;
using System.Net.Http;
using System.Windows;
using System.Windows.Input;

namespace BOS_App
{
    public class InventoryItem
    {
        public string Name { get; set; } = "";
        public double Quantity { get; set; }
        public string Unit { get; set; } = "szt";
        public string Price { get; set; } = "";
    }

    public partial class WarehouseWindow : Window
    {
        private static readonly HttpClient _http = new HttpClient();
        private readonly ApiClient _api;

        public WarehouseWindow()
        {
            InitializeComponent();
            _api = new ApiClient(_http);

            Loaded += async (s, e) => await LoadInventoryAsync();
        }

        private async Task LoadInventoryAsync()
        {
            try
            {
                if (SessionContext.SelectedStation == null)
                {
                    MessageBox.Show("Brak wybranej stacji.", "Błąd", MessageBoxButton.OK, MessageBoxImage.Warning);
                    return;
                }

                var stationId = SessionContext.SelectedStation.id;
                var items = await _api.GetInventoryAsync(stationId);

                // mapowanie do tabeli Twojego UI
                var view = items
                    .Select(sp => new InventoryItem
                    {
                        Name = sp.product?.name ?? "(unknown)",
                        Quantity = sp.stock_quantity,
                        Unit = IsFuel(sp.product?.name) ? "L" : "szt",
                        Price = sp.price.ToString("0.00")
                    })
                    .OrderBy(x => x.Name)
                    .ToList();

                GridInventory.ItemsSource = view;
            }
            catch (Exception ex)
            {
                MessageBox.Show(ex.Message, "Błąd API", MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private bool IsFuel(string? name)
        {
            if (string.IsNullOrWhiteSpace(name)) return false;
            var n = name.Trim().ToUpperInvariant();
            return n is "PB95" or "PB98" or "ON" or "LPG" or "ADBLUE";
        }

        private void BtnClose_Click(object sender, RoutedEventArgs e) => Close();

        private async void BtnPrint_Click(object sender, RoutedEventArgs e)
        {
            await LoadInventoryAsync();
            MessageBox.Show("Odświeżono stan magazynowy (wydruk – moduł w budowie).", "Info",
                MessageBoxButton.OK, MessageBoxImage.Information);
        }

        private void Window_KeyDown(object sender, KeyEventArgs e)
        {
            if (e.Key == Key.Escape) Close();
            else if (e.Key == Key.F5) BtnPrint_Click(null, null);
        }
    }
}