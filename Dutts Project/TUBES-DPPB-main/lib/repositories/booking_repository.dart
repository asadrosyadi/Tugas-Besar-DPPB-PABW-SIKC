import 'package:dio/dio.dart';
import '../models/booking_model.dart';
import '../services/network_service.dart';

class BookingRepository {
  final NetworkService _networkService = NetworkService();

  Future<bool> createBooking(Booking booking) async {
    try {
      final response = await _networkService.dio.post('/booking', data: booking.toJson(), 
        options: Options(
          followRedirects: false, // In case 302 is still returned, prevent auto redirect if it mimics browser behavior
          validateStatus: (status) {
             return status! < 500; // Accept 302 as success-like if needed or strictly 200
          }
        )
      );

      // Relaxed check: Accept 200, 201, or 302 as success regardless of body
      // This handles cases where backend returns HTML or Redirects instead of JSON
      if (response.statusCode != null && (response.statusCode! >= 200 && response.statusCode! < 300 || response.statusCode == 302)) {
        return true;
      }
      
    } catch (e) {
      if (e is DioException) {
         print("Booking error: ${e.response?.data}");
      }
      rethrow;
    }
    return false;
  }
}
