import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../models/employee.dart';
import '../services/api_service.dart';
import 'attendance_screen.dart';

class EmployeeDetailScreen extends StatefulWidget {
  final Employee employee;

  const EmployeeDetailScreen({super.key, required this.employee});

  @override
  State<EmployeeDetailScreen> createState() => _EmployeeDetailScreenState();
}

class _EmployeeDetailScreenState extends State<EmployeeDetailScreen> {
  List<Map<String, dynamic>> _attendance = [];
  bool _loadingHistory = true;

  @override
  void initState() {
    super.initState();
    _loadHistory();
  }

  Future<void> _loadHistory() async {
    try {
      final res = await ApiService().get('/employees/${widget.employee.id}');
      final data = res.data['data'];
      setState(() {
        _attendance = List<Map<String, dynamic>>.from(data['attendance'] ?? []);
      });
    } catch (_) {
      // Non-fatal: history fails silently
    } finally {
      setState(() => _loadingHistory = false);
    }
  }

  String _todayFormatted() => DateFormat('yyyy-MM-dd').format(DateTime.now());

  @override
  Widget build(BuildContext context) {
    final e = widget.employee;
    return Scaffold(
      appBar: AppBar(
        title: Text(e.name),
        backgroundColor: const Color(0xFF1a73e8),
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          Container(
            color: const Color(0xFF1a73e8).withOpacity(0.05),
            padding: const EdgeInsets.all(20),
            child: Row(
              children: [
                CircleAvatar(
                  radius: 36,
                  backgroundColor: const Color(0xFF1a73e8).withOpacity(0.2),
                  child: Text(e.name[0].toUpperCase(),
                      style: const TextStyle(fontSize: 28, fontWeight: FontWeight.bold, color: Color(0xFF1a73e8))),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(e.name, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
                      const SizedBox(height: 4),
                      Row(children: [
                        const Icon(Icons.location_on, size: 14, color: Colors.grey),
                        const SizedBox(width: 4),
                        Expanded(child: Text(e.workLocation, style: const TextStyle(color: Colors.grey))),
                      ]),
                      const SizedBox(height: 4),
                      Text('₹${e.dailySalary.toStringAsFixed(2)} / shift',
                          style: const TextStyle(fontSize: 13, color: Colors.green)),
                    ],
                  ),
                ),
              ],
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(16),
            child: SizedBox(
              width: double.infinity,
              child: ElevatedButton.icon(
                icon: const Icon(Icons.calendar_today),
                label: const Text('Mark Attendance'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: const Color(0xFF1a73e8),
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 14),
                ),
                onPressed: () => Navigator.push(context, MaterialPageRoute(
                    builder: (_) => AttendanceScreen(employee: e))).then((_) => _loadHistory()),
              ),
            ),
          ),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16),
            child: Row(children: [
              const Text('Recent Attendance', style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16)),
              const Spacer(),
              if (_loadingHistory) const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2)),
            ]),
          ),
          const SizedBox(height: 8),
          Expanded(
            child: _attendance.isEmpty
                ? const Center(child: Text('No attendance history.', style: TextStyle(color: Colors.grey)))
                : ListView.builder(
                    itemCount: _attendance.length,
                    itemBuilder: (context, i) {
                      final a = _attendance[i];
                      final status = a['status'] as String? ?? '';
                      final shift = a['shift'] as String?;
                      final isPresent = status == 'present';
                      return ListTile(
                        leading: Icon(
                          isPresent ? Icons.check_circle : Icons.cancel,
                          color: isPresent ? Colors.green : Colors.red,
                        ),
                        title: Text(a['date']?.toString() ?? ''),
                        subtitle: Text([
                          status,
                          if (shift != null && shift.isNotEmpty) shift,
                        ].join(' · ')),
                        trailing: a['date'] == _todayFormatted()
                            ? const Chip(label: Text('Today'), visualDensity: VisualDensity.compact)
                            : null,
                      );
                    },
                  ),
          ),
        ],
      ),
    );
  }
}
