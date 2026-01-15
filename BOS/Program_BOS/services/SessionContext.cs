using Program_BOS.dto;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Program_BOS.services
{
    public static class SessionContext
    {
        public static string ApiBaseUrl { get; set; } = "https://markow.pl/mkspetrol/api";

        public static string? Token { get; set; }
        public static UserDto? LoggedUser { get; set; }

        public static List<StationDto> Stations { get; set; } = new();
        public static StationDto? SelectedStation { get; set; }

        public static void Clear()
        {
            Token = null;
            LoggedUser = null;
            Stations = new List<StationDto>();
            SelectedStation = null;
        }
    }
}
