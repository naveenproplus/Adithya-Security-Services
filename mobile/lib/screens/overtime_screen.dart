import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/employee.dart';
import '../services/api_service.dart';

class OvertimeScreen extends StatefulWidget {
  final Employee employee;

  const OvertimeScreen({super.key, required this.employee});

  @override
  State<OvertimeScreen> createState() => _OvertimeScreenState();
}

class _OvertimeScreenState extends State<OvertimeScreen> {
  DateTime _selectedDate = DateTime.now();
  final _hoursCtrl = TextEditingController();
  bool _loading = false;
  String? _message;
  bool _isError = false;

  @override
  void dispose() {
    _hoursCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    final hoursText = _hoursCtrl.text.trim();
    final hours     = double.tryParse(hoursText);

    if (hours == null || hours < 0.25 || hours > 24) {
      setState(() { _isError = true; _message = 'Enter valid hours (0.25 – 24).'; });
      return;
    }

    setState(() { _loading = true; _message = null; });
    final dateStr = DateFormat('yyyy-MM-dd').format(_selectedDate);

    try {
      final res = await ApiService().post(
        '/employees/${widget.employee.id}/overtime',
        {'date': dateStr, 'hours': hours},
      );
      setState(() {
        _isError = res.data['success'] != true;
        _message = res.data['message'] ?? 'Done.';
      });
      if (res.data['success'] == true) _hoursCtrl.clear();
    } catch (e) {
      final errStr = e.toString();
      final msg = errStr.contains('422')
          ? 'Validation error — ensure the employee is Present on this date.'
          : 'Request failed: $e';
      setState(() { _isError = true; _message = msg; });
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
        title: Text('Overtime — ${e.name}'),
        backgroundColor: Colors.orange,
        foregroundColor: Colors.white,
      ),
      body: Padding(
        padding: const EdgeInsets.all(24),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(e.name, style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
            Text(e.workLocation, style: const TextStyle(color: Colors.grey)),
            Text('Rate: ₹${e.extraHourRate.toStringAsFixed(2)}/hr',
                style: const TextStyle(color: Colors.orange, fontWeight: FontWeight.w500)),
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
                child: Row(children: [
                  const Icon(Icons.calendar_today, color: Colors.orange),
                  const SizedBox(width: 12),
                  Text(DateFormat('dd MMM yyyy').format(_selectedDate), style: const TextStyle(fontSize: 16)),
                  const Spacer(),
                  const Icon(Icons.arrow_drop_down),
                ]),
              ),
            ),
            const SizedBox(height: 24),

            const Text('Extra Hours', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15)),
            const SizedBox(height: 8),
            TextField(
              controller: _hoursCtrl,
              keyboardType: const TextInputType.numberWithOptions(decimal: true),
              decoration: const InputDecoration(
                hintText: 'e.g. 2.5',
                prefixIcon: Icon(Icons.timer, color: Colors.orange),
                suffixText: 'hrs',
              ),
            ),
            const SizedBox(height: 8),
            const Text('Note: Overtime can only be logged on days the employee is marked Present.',
                style: TextStyle(fontSize: 12, color: Colors.grey)),
            const SizedBox(height: 24),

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
                  Expanded(child: Text(_message!, style: TextStyle(color: _isError ? Colors.red : Colors.green))),
                ]),
              ),

            const Spacer(),
            SizedBox(
              width: double.infinity,
              height: 52,
              child: ElevatedButton(
                onPressed: _loading ? null : _submit,
                style: ElevatedButton.styleFrom(
                  backgroundColor: Colors.orange,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                ),
                child: _loading
                    ? const CircularProgressIndicator(color: Colors.white, strokeWidth: 2)
                    : const Text('Log Overtime', style: TextStyle(fontSize: 16)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
