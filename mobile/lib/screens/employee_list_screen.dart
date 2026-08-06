import 'package:flutter/material.dart';
import '../models/employee.dart';
import '../services/api_service.dart';
import '../services/auth_service.dart';
import 'employee_detail_screen.dart';
import 'login_screen.dart';

class EmployeeListScreen extends StatefulWidget {
  const EmployeeListScreen({super.key});

  @override
  State<EmployeeListScreen> createState() => _EmployeeListScreenState();
}

class _EmployeeListScreenState extends State<EmployeeListScreen> {
  List<Employee> _employees = [];
  List<Employee> _filtered  = [];
  bool _loading = true;
  String? _error;
  String _search = '';
  String? _agentName;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() { _loading = true; _error = null; });
    try {
      _agentName = await AuthService().getAgentName();
      final res  = await ApiService().get('/employees');
      final data = (res.data['data'] as List)
          .map((e) => Employee.fromJson(e as Map<String, dynamic>))
          .toList();
      setState(() { _employees = data; _filtered = data; });
    } catch (e) {
      setState(() => _error = 'Failed to load employees: $e');
    } finally {
      setState(() => _loading = false);
    }
  }

  void _filter(String q) {
    setState(() {
      _search   = q;
      _filtered = _employees.where((e) =>
          e.name.toLowerCase().contains(q.toLowerCase()) ||
          e.workLocation.toLowerCase().contains(q.toLowerCase())).toList();
    });
  }

  Future<void> _logout() async {
    await AuthService().logout();
    if (mounted) {
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => const LoginScreen()));
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('My Employees'),
        backgroundColor: const Color(0xFF1a73e8),
        foregroundColor: Colors.white,
        actions: [
          IconButton(icon: const Icon(Icons.logout), onPressed: _logout, tooltip: 'Logout'),
        ],
      ),
      body: Column(
        children: [
          if (_agentName != null)
            Container(
              color: const Color(0xFF1a73e8).withOpacity(0.1),
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
              child: Row(children: [
                const Icon(Icons.person, color: Color(0xFF1a73e8)),
                const SizedBox(width: 8),
                Text('Agent: $_agentName', style: const TextStyle(fontWeight: FontWeight.w500)),
              ]),
            ),
          Padding(
            padding: const EdgeInsets.all(12),
            child: TextField(
              decoration: InputDecoration(
                hintText: 'Search employees or locations…',
                prefixIcon: const Icon(Icons.search),
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(10)),
                filled: true,
                fillColor: Colors.white,
              ),
              onChanged: _filter,
            ),
          ),
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator())
                : _error != null
                    ? Center(child: Column(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          Text(_error!, style: const TextStyle(color: Colors.red)),
                          const SizedBox(height: 12),
                          ElevatedButton(onPressed: _load, child: const Text('Retry')),
                        ],
                      ))
                    : _filtered.isEmpty
                        ? Center(child: Text(_search.isEmpty ? 'No employees assigned.' : 'No results for "$_search".'))
                        : RefreshIndicator(
                            onRefresh: _load,
                            child: ListView.builder(
                              itemCount: _filtered.length,
                              itemBuilder: (_, i) {
                                final e = _filtered[i];
                                return Card(
                                  margin: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                                  child: ListTile(
                                    leading: CircleAvatar(
                                      backgroundColor: const Color(0xFF1a73e8).withOpacity(0.15),
                                      child: Text(e.name[0].toUpperCase(),
                                          style: const TextStyle(fontWeight: FontWeight.bold, color: Color(0xFF1a73e8))),
                                    ),
                                    title: Text(e.name, style: const TextStyle(fontWeight: FontWeight.w600)),
                                    subtitle: Text(e.workLocation),
                                    trailing: Column(
                                      mainAxisAlignment: MainAxisAlignment.center,
                                      crossAxisAlignment: CrossAxisAlignment.end,
                                      children: [
                                        Text('₹${e.dailySalary.toStringAsFixed(0)}/day',
                                            style: const TextStyle(fontSize: 12, color: Colors.green, fontWeight: FontWeight.w500)),
                                        const Icon(Icons.chevron_right, color: Colors.grey),
                                      ],
                                    ),
                                    onTap: () {
                                      Navigator.push(
                                        context,
                                        MaterialPageRoute(builder: (_) => EmployeeDetailScreen(employee: e)),
                                      ).then((_) => _load());
                                    },
                                  ),
                                );
                              },
                            ),
                          ),
          ),
        ],
      ),
    );
  }
}
