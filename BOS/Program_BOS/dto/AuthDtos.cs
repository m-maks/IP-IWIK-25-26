using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace Program_BOS.dto
{
    public class UserDto
    {
        public int id { get; set; }
        public string name { get; set; } = "";
        public string lastName { get; set; } = "";
        public string email { get; set; } = "";
        public int role { get; set; }
    }

    public class StationDto
    {
        public int id { get; set; }
        public object? address { get; set; } // JSON
    }

    public class FranchiseeLoginRequest
    {
        public string email { get; set; } = "";
        public string password { get; set; } = "";
    }

    public class FranchiseeLoginResponse
    {
        public string token { get; set; } = "";
        public string token_type { get; set; } = "Bearer";
        public UserDto user { get; set; } = new UserDto();
        public List<StationDto> stations { get; set; } = new List<StationDto>();
    }
}
