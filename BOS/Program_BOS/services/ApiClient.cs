using Program_BOS.dto;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Net.Http;
using System.Net.Http.Headers;
using System.Text;
using System.Text.Json;
using System.Text.Json.Serialization;
using System.Threading.Tasks;

namespace Program_BOS.services
{
    public class ApiClient
    {
        private readonly HttpClient _http;

        private static readonly JsonSerializerOptions JsonOptions = new()
        {
            PropertyNameCaseInsensitive = true,
            NumberHandling = JsonNumberHandling.AllowReadingFromString
        };

        public ApiClient(HttpClient http)
        {
            _http = http;
        }

        private void ApplyAuth()
        {
            _http.DefaultRequestHeaders.Authorization = null;

            if (!string.IsNullOrWhiteSpace(SessionContext.Token))
            {
                _http.DefaultRequestHeaders.Authorization =
                    new AuthenticationHeaderValue("Bearer", SessionContext.Token);
            }
        }

        public async Task<FranchiseeLoginResponse> FranchiseeLoginAsync(string email, string password)
        {
            var payload = new FranchiseeLoginRequest { email = email, password = password };
            string json = JsonSerializer.Serialize(payload);

            using var content = new StringContent(json, Encoding.UTF8, "application/json");

            var resp = await _http.PostAsync($"{SessionContext.ApiBaseUrl}/auth/franchisee/login", content);
            string body = await resp.Content.ReadAsStringAsync();

            if (!resp.IsSuccessStatusCode)
                throw new Exception($"Login failed: {(int)resp.StatusCode}\n{body}");

            var data = JsonSerializer.Deserialize<FranchiseeLoginResponse>(body, JsonOptions);
            if (data == null || string.IsNullOrWhiteSpace(data.token))
                throw new Exception("Invalid login response.");

            return data;
        }

        public async Task LogoutAsync()
        {
            ApplyAuth();

            // zgodnie z Twoim API: logout usuwa currentAccessToken()
            var resp = await _http.PostAsync($"{SessionContext.ApiBaseUrl}/auth/logout",
                new StringContent("{}", Encoding.UTF8, "application/json"));

            // nawet jeśli się nie uda, i tak czyścimy sesję lokalnie
        }

        public async Task<List<StationProductDto>> GetInventoryAsync(int stationId)
        {
            ApplyAuth();

            var resp = await _http.GetAsync($"{SessionContext.ApiBaseUrl}/franchisee/stations/{stationId}/inventory");
            string body = await resp.Content.ReadAsStringAsync();

            if (!resp.IsSuccessStatusCode)
                throw new Exception($"Inventory failed: {(int)resp.StatusCode}\n{body}");

            var data = JsonSerializer.Deserialize<List<StationProductDto>>(body, JsonOptions);
            return data ?? new List<StationProductDto>();
        }
    }
}
