using System.Configuration;
using System.Data;
using System.Windows;

namespace Apka_1;

/// <summary>
/// Interaction logic for App.xaml
/// </summary>
public partial class App : Application
{
    protected override void OnStartup(StartupEventArgs e)
    {
        base.OnStartup(e);

        this.ShutdownMode = ShutdownMode.OnExplicitShutdown;

        var loginWindow = new LoginWindow();
        bool? result = loginWindow.ShowDialog();

        if (result == true)
        {
            //MessageBox.Show("Logowanie powiodło się!", "Sukces", MessageBoxButton.OK, MessageBoxImage.Information);
            var mainWindow = new MainWindow();
            this.MainWindow = mainWindow;   // ważne, żeby WPF wiedział, które okno jest główne

            //this.ShutdownMode = ShutdownMode.OnMainWindowClose;

            mainWindow.Show();
        }
        else
        {
            Shutdown();
        }
    }
}