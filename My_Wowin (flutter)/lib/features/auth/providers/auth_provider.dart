import 'dart:convert';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';
import '../../../core/constants/api_constants.dart';
import '../../../core/services/cache_service.dart';
import '../../cart/providers/cart_provider.dart';
import '../../chat/providers/chat_provider.dart';

class AuthState {
  final bool isLoading;
  final bool isAuthenticated;
  final String? token;
  final String? errorMessage;
  final String? pendingOtpEmail;

  AuthState({
    this.isLoading = false,
    this.isAuthenticated = false,
    this.token,
    this.errorMessage,
    this.pendingOtpEmail,
  });

  AuthState copyWith({
    bool? isLoading,
    bool? isAuthenticated,
    String? token,
    String? errorMessage,
    String? pendingOtpEmail,
  }) {
    return AuthState(
      isLoading: isLoading ?? this.isLoading,
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      token: token ?? this.token,
      errorMessage: errorMessage,
      pendingOtpEmail: pendingOtpEmail,
    );
  }
}

// 1. MENGGUNAKAN 'Notifier' SEBAGAI STANDAR BARU
class AuthNotifier extends Notifier<AuthState> {

  // 2. Wajib menggunakan fungsi build() untuk nilai awal
  @override
  AuthState build() {
    _checkToken(); // Otomatis cek token saat aplikasi pertama kali dibuka
    return AuthState(); // Mengembalikan nilai default (belum login)
  }

  Future<void> _checkToken() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('auth_token');
    if (token != null && token.isNotEmpty) {
      state = state.copyWith(isAuthenticated: true, token: token);
    }
  }

  Future<void> _syncDeviceFcmToken(SharedPreferences prefs, String authToken) async {
    final deviceFcmToken = prefs.getString('device_fcm_token');
    if (deviceFcmToken != null && deviceFcmToken.isNotEmpty) {
      try {
        await http.post(
          Uri.parse('$baseUrl/fcm-token'),
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'Authorization': 'Bearer $authToken',
          },
          body: json.encode({'fcm_token': deviceFcmToken}),
        ).timeout(const Duration(seconds: 6));
      } catch (_) {}
    }
  }

  // Tambahkan parameter rememberMe (default true untuk persistensi dan kompatibilitas)
  Future<bool> login(String username, String password, {bool rememberMe = true}) async {
    state = state.copyWith(isLoading: true, errorMessage: null, pendingOtpEmail: null);

    try {
      final url = Uri.parse('$baseUrl/login');
      final response = await http.post(
        url,
        headers: {'Accept': 'application/json'},
        body: {
          'username': username,
          'password': password,
        },
      ).timeout(const Duration(seconds: 12));

      final responseData = json.decode(response.body);

      if (response.statusCode == 200 && responseData['token'] != null) {
        final token = responseData['token'].toString();

        // Selalu simpan token ke SharedPreferences agar seluruh fitur aplikasi
        // (Profil, Keranjang, Checkout, Riwayat, Chat) dapat mengakses API
        // dan sesi login tidak ter-logout sendiri saat membuka ulang aplikasi.
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', token);

        // Sinkronisasi FCM token perangkat ke server untuk notifikasi push real-time
        _syncDeviceFcmToken(prefs, token);

        state = state.copyWith(
          isLoading: false,
          isAuthenticated: true,
          token: token,
          pendingOtpEmail: null,
        );
        return true;
      } else {
        final bool requiresOtp = responseData['requires_otp'] == true ||
            (responseData['message']?.toString().toLowerCase().contains('otp') ?? false);
        final String? otpEmail = requiresOtp
            ? (responseData['email']?.toString() ?? (username.contains('@') ? username : null))
            : null;
        state = state.copyWith(
          isLoading: false,
          errorMessage: responseData['message'] ?? 'Login Gagal. Periksa kembali data Anda.',
          pendingOtpEmail: otpEmail,
        );
        return false;
      }
    } catch (e) {
      // Mengembalikan pesan error UI yang rapi (Error debug disembunyikan)
      state = state.copyWith(
        isLoading: false,
        errorMessage: 'Gagal terhubung ke server. Periksa koneksi internet.',
        pendingOtpEmail: null,
      );
      return false;
    }
  }

  Future<void> logout() async {
    final prefs = await SharedPreferences.getInstance();
    final currentToken = state.token ?? prefs.getString('auth_token');

    // Cabut token Sanctum & hapus fcm_token di server (best-effort)
    if (currentToken != null && currentToken.isNotEmpty) {
      try {
        await http.post(
          Uri.parse('$baseUrl/logout'),
          headers: {
            'Accept': 'application/json',
            'Authorization': 'Bearer $currentToken',
          },
        ).timeout(const Duration(seconds: 4));
      } catch (_) {}
    }

    await prefs.remove('auth_token');
    await prefs.remove('cached_user_profile');
    await prefs.remove('last_reward_claim_date');
    await CacheService.clearUserProfile();
    await ref.read(cartProvider.notifier).clearLocalState();
    ref.read(chatProvider.notifier).clear();

    state = AuthState();
  }

  // Fungsi tambahan untuk login otomatis dari halaman OTP
  Future<void> manualLogin(String token) async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString('auth_token', token);
    _syncDeviceFcmToken(prefs, token);
    state = state.copyWith(
      isLoading: false,
      isAuthenticated: true,
      token: token,
      pendingOtpEmail: null,
    );
  }
}

// 3. MENGGUNAKAN 'NotifierProvider'
final authProvider = NotifierProvider<AuthNotifier, AuthState>(() {
  return AuthNotifier();
});