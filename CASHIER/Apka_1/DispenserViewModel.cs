using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Apka_1
{
    public class DispenserViewModel
    {
        public int Id { get; set; }                 // np. 1,2,3...
        public string Label { get; set; }           // np. "1"
        public string FuelName { get; set; }        // np. "PB95"
        public string BackgroundColor { get; set; }   // np. "#FFDDDDDD"
        public int ProductId { get; set; }          // ID produktu paliwowego z API
        public double PricePerLiter { get; set; }   // cena za litr
        public double Liters { get; set; }          // ile litrów zatankowane
        public double Amount => Math.Round(Liters * PricePerLiter, 2);

        public bool IsFueling { get; set; }         // true = "kręci się"
        public bool IsLocked { get; set; }          // true = "🔒" / gotowy do skasowania

        // prosty helper do wyświetlania "65.660" itp.
        public string LitersString => Liters.ToString("0.000");
        public string AmountIntegerPart => ((int)Amount).ToString();
        public string AmountFractionPart => ((int)((Amount - (int)Amount) * 100)).ToString("00");

        public string StatusIcon => IsFueling ? "⟳" : (IsLocked ? "🔒" : ""); // spinner vs kłódka vs nic
    }

}
