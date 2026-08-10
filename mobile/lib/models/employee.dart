class Employee {
  final int id;
  final String name;
  final String? mobile;
  final String workLocation;
  final double dailySalary;
  final String? photoUrl;

  const Employee({
    required this.id,
    required this.name,
    this.mobile,
    required this.workLocation,
    required this.dailySalary,
    this.photoUrl,
  });

  factory Employee.fromJson(Map<String, dynamic> json) => Employee(
        id: json['id'],
        name: json['name'],
        mobile: json['mobile'],
        workLocation: json['work_location'],
        dailySalary: (json['daily_salary'] as num).toDouble(),
        photoUrl: json['photo_url'],
      );
}
