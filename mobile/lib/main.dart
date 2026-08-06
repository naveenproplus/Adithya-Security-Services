import 'package:flutter/material.dart';
import 'services/auth_service.dart';
import 'screens/login_screen.dart';
import 'screens/employee_list_screen.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  final bool loggedIn = await AuthService().isLoggedIn();
  runApp(SaiSecuritiesApp(initiallyLoggedIn: loggedIn));
}

class SaiSecuritiesApp extends StatelessWidget {
  final bool initiallyLoggedIn;

  const SaiSecuritiesApp({super.key, required this.initiallyLoggedIn});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Sai Securities',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        colorScheme: ColorScheme.fromSeed(seedColor: const Color(0xFF1a73e8)),
        useMaterial3: true,
        inputDecorationTheme: const InputDecorationTheme(
          border: OutlineInputBorder(),
          contentPadding: EdgeInsets.symmetric(horizontal: 16, vertical: 14),
        ),
      ),
      home: initiallyLoggedIn ? const EmployeeListScreen() : const LoginScreen(),
      routes: {
        '/login': (_) => const LoginScreen(),
        '/employees': (_) => const EmployeeListScreen(),
      },
    );
  }
}
