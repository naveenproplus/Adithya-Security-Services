import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/employee.dart';
import '../services/api_service.dart';

class AttendanceScreen extends StatefulWidget {
  final Employee employee;

  const AttendanceScreen({super.key, required this.employee});

  @override
  State<AttendanceScreen> createState() => _AttendanceScreenState();
}

class _AttendanceScreenState extends State<AttendanceScreen> {
  DateTime _selectedDate = DateTime.now();
  String _status = 'present';
  String _shift = 'day';
  bool _loading = false;
  String? _message;
  bool _isError = false;

  Future<void> _submit() async {
    setState(() {
      _loading = true;
      _message = null;
    });
    final dateStr = DateFormat('yyyy-MM-dd').format(_selectedDate);

    final body = <String, dynamic>{
      'date': dateStr,
      'status': _status,
    };
    if (_status == 'present') {
      body['shift'] = _shift;
    }

    try {
      final res = await ApiService().post(
        '/employees/${widget.employee.id}/attendance',
        body,
      );
      setState(() {
        _isError = res.data['success'] != true;
        _message = res.data['message'] ?? 'Done.';
      });
    } catch (e) {
      final errorMsg = e.toString().contains('422')
          ? 'Validation error — check date, status, or shift.'
          : 'Request failed: $e';
      setState(() {
        _isError = true;
        _message = errorMsg;
      });
    } finally {
      setState(() => _loading = false);
    }
  }

  Future<void> _pickDate() async {
    final picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate,
      firstDate: DateTime.now().subtract(const Duration(days: 30)),
      lastDate: DateTime.now(),
    );
    if (picked != null) setState(() => _selectedDate = picked);
  }

  @override
  Widget build(BuildContext context) {
    final e = widget.employee;
    return Scaffold(
      appBar: AppBar(
        title: Text('Attendance — ${e.name}'),
        backgroundColor: const Color(0xFF1a73e8),
        foregroundColor: Colors.white,
      ),
      body: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(e.name, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
            Text(e.workLocation, style: const TextStyle(color: Colors.grey)),
            const SizedBox(height: 28),
            const Text('Date', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15)),
            const SizedBox(height: 8),
            GestureDetector(
              onTap: _pickDate,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                decoration: BoxDecoration(
                  border: Border.all(color: Colors.grey.shade400),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  children: [
                    const Icon(Icons.calendar_today, color: Color(0xFF1a73e8)),
                    const SizedBox(width: 12),
                    Text(DateFormat('dd MMM yyyy').format(_selectedDate), style: const TextStyle(fontSize: 16)),
                    const Spacer(),
                    const Icon(Icons.arrow_drop_down),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 24),
            const Text('Status', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15)),
            const SizedBox(height: 8),
            Row(
              children: [
                Expanded(child: _statusCard('present', 'Present', Icons.check_circle, Colors.green)),
                const SizedBox(width: 12),
                Expanded(child: _statusCard('absent', 'Absent', Icons.cancel, Colors.red)),
              ],
            ),
            if (_status == 'present') ...[
              const SizedBox(height: 24),
              const Text('Shift', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15)),
              const SizedBox(height: 8),
              Row(
                children: [
                  Expanded(child: _shiftCard('day', 'Day')),
                  const SizedBox(width: 8),
                  Expanded(child: _shiftCard('night', 'Night')),
                  const SizedBox(width: 8),
                  Expanded(child: _shiftCard('both', 'Both')),
                ],
              ),
            ],
            const SizedBox(height: 28),
            if (_message != null)
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: _isError ? Colors.red.shade50 : Colors.green.shade50,
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(children: [
                  Icon(_isError ? Icons.error_outline : Icons.check_circle_outline,
                      color: _isError ? Colors.red : Colors.green),
                  const SizedBox(width: 8),
                  Expanded(
                      child: Text(_message!,
                          style: TextStyle(color: _isError ? Colors.red : Colors.green))),
                ]),
              ),
            const Spacer(),
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: _loading ? null : _submit,
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF1a73e8),
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
                child: _loading
                    ? const CircularProgressIndicator(color: Colors.white, strokeWidth: 2)
                    : const Text('Save Attendance', style: TextStyle(fontSize: 16)),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _statusCard(String value, String label, IconData icon, Color color) {
    final selected = _status == value;
    return GestureDetector(
      onTap: () => setState(() => _status = value),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 16),
        decoration: BoxDecoration(
          color: selected ? color.withOpacity(0.12) : Colors.white,
          border: Border.all(color: selected ? color : Colors.grey.shade300, width: selected ? 2 : 1),
          borderRadius: BorderRadius.circular(10),
        ),
        child: Column(
          children: [
            Icon(icon, color: selected ? color : Colors.grey, size: 32),
            const SizedBox(height: 6),
            Text(label,
                style: TextStyle(
                    fontWeight: FontWeight.w600, color: selected ? color : Colors.grey.shade600)),
          ],
        ),
      ),
    );
  }

  Widget _shiftCard(String value, String label) {
    final selected = _shift == value;
    return GestureDetector(
      onTap: () => setState(() => _shift = value),
      child: Container(
        padding: const EdgeInsets.symmetric(vertical: 12),
        decoration: BoxDecoration(
          color: selected ? const Color(0xFF1a73e8).withOpacity(0.12) : Colors.white,
          border: Border.all(
              color: selected ? const Color(0xFF1a73e8) : Colors.grey.shade300,
              width: selected ? 2 : 1),
          borderRadius: BorderRadius.circular(10),
        ),
        child: Center(
          child: Text(label,
              style: TextStyle(
                  fontWeight: FontWeight.w600,
                  color: selected ? const Color(0xFF1a73e8) : Colors.grey.shade600)),
        ),
      ),
    );
  }
}
