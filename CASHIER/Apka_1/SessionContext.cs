using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Apka_1
{
    public static class SessionContext
    {
        public static string Token { get; set; }
        public static AuthUserDto LoggedUser { get; set; }
        public static AuthStationDto Station { get; set; }
        public static string ApiBaseUrl { get; set; }
    }

}
