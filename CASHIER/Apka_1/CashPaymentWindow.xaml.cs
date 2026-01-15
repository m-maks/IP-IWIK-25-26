using System;
using System.Globalization;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Media;

namespace Apka_1
{
    public partial class CashPaymentWindow : Window
    {
        private double _amountToPay;
        private double _amountTendered;
        private double _change;
        private bool _isNewEntry = true;

        public CashPaymentWindow(double totalAmountToPay)
        {
            InitializeComponent();
            _amountToPay = totalAmountToPay;
            
            // Kwota do zapłaty
            txtToPay.Text = _amountToPay.ToString("N2", CultureInfo.GetCultureInfo("pl-PL"));
            
            // Startowe zero
            txtTendered.Text = "0,00";
        }

        // --- OBSŁUGA KLAWIATURY NUMERYCZNEJ ---
        private void BtnNum_Click(object sender, RoutedEventArgs e)
        {
            Button btn = sender as Button;
            string value = btn.Content.ToString();

            if (_isNewEntry)
            {
                if (value == ",")
                    txtTendered.Text = "0,";
                else
                    txtTendered.Text = value;
                
                _isNewEntry = false;
            }
            else
            {
                if (value == ",")
                {
                    if (!txtTendered.Text.Contains(","))
                        txtTendered.Text += value;
                }
                else
                {
                    if (txtTendered.Text.Length < 10) 
                        txtTendered.Text += value;
                }
            }
        }

        // --- OBSŁUGA "C" (CZYŚĆ WSZYSTKO) ---
        private void BtnClear_Click(object sender, RoutedEventArgs e)
        {
            // Resetujemy do zera
            txtTendered.Text = "0,00";
            // Ustawiamy flagę, że kolejne kliknięcie cyfry nadpisze to zero
            _isNewEntry = true;
        }

        // --- OBSŁUGA "X" (ZAMKNIJ OKNO) ---
        private void BtnClose_Click(object sender, RoutedEventArgs e)
        {
            // DialogResult = false oznacza anulowanie transakcji
            this.DialogResult = false;
            this.Close();
        }

        // --- LOGIKA PRZELICZANIA ---
        private void TxtTendered_TextChanged(object sender, TextChangedEventArgs e)
        {
            if (txtChange == null || btnConfirm == null || txtError == null) 
                return;

            string rawText = txtTendered.Text.Replace(".", ","); 

            if (double.TryParse(rawText, NumberStyles.Any, CultureInfo.GetCultureInfo("pl-PL"), out _amountTendered))
            {
                _change = _amountTendered - _amountToPay;
                
                txtChange.Text = _change.ToString("N2", CultureInfo.GetCultureInfo("pl-PL"));

                if (_change >= 0)
                {
                    btnConfirm.IsEnabled = true;
                    txtChange.Foreground = Brushes.Black;
                }
                else
                {
                    btnConfirm.IsEnabled = false;
                    txtChange.Foreground = Brushes.Red;
                }
            }
            else
            {
                btnConfirm.IsEnabled = false;
            }
        }

        private void BtnConfirm_Click(object sender, RoutedEventArgs e)
        {
            this.DialogResult = true;
            this.Close();
        }

        private void BtnDrawer_Click(object sender, RoutedEventArgs e)
        {
            MessageBox.Show("Sygnał otwarcia szuflady wysłany!", "Szuflada", MessageBoxButton.OK, MessageBoxImage.Information);
        }
    }
}