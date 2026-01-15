using System;
using System.Windows;
using System.Windows.Threading; // Potrzebne do Timera

namespace Apka_1
{
    public partial class CardPaymentWindow : Window
    {
        private DispatcherTimer _simulationTimer;

        public CardPaymentWindow(double amountToPay)
        {
            InitializeComponent();
            // Można tu wyświetlić kwotę, jeśli chcesz, np. w nagłówku
        }

        // Obsługa kliknięcia KARTA lub BLIK
        private void BtnMethod_Click(object sender, RoutedEventArgs e)
        {
            // 1. Ukryj wybór, pokaż komunikat o PinPadzie
            GridSelection.Visibility = Visibility.Collapsed;
            GridProcessing.Visibility = Visibility.Visible;

            // 2. Uruchom symulację płatności (Timer na 3 sekundy)
            // W prawdziwej aplikacji tutaj wysłałbyś sygnał do terminala płatniczego
            _simulationTimer = new DispatcherTimer();
            _simulationTimer.Interval = TimeSpan.FromSeconds(3);
            _simulationTimer.Tick += SimulationTimer_Tick;
            _simulationTimer.Start();
        }

        // Co się dzieje po upływie czasu (Symulacja sukcesu)
        private void SimulationTimer_Tick(object sender, EventArgs e)
        {
            // Zatrzymaj timer, żeby nie wykonał się ponownie
            _simulationTimer.Stop();

            // Zamknij okno z sukcesem
            this.DialogResult = true;
            this.Close();
        }

        // Zamknięcie okna (Anulowanie ręczne)
        private void BtnClose_Click(object sender, RoutedEventArgs e)
        {
            // Jeśli timer działał, zatrzymaj go
            if (_simulationTimer != null && _simulationTimer.IsEnabled)
            {
                _simulationTimer.Stop();
            }

            this.DialogResult = false;
            this.Close();
        }
    }
}