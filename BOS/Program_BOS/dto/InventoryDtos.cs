using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Program_BOS.dto
{
    public class ProductDto
    {
        public int id { get; set; }
        public string? ean_code { get; set; }
        public string name { get; set; } = "";
    }

    public class StationProductDto
    {
        public int id { get; set; }
        public int station_id { get; set; }
        public int product_id { get; set; }
        public double stock_quantity { get; set; }
        public double price { get; set; }
        public ProductDto product { get; set; } = new ProductDto();
    }
}
