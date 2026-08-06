class Employee {
  final int id;
  final String name;
  final String? mobile;
  final String workLocation;
  final double dailySalary;
  final double extraHourRate;
  final String? photoUrl;

  const Employee({
    required this.id,
    required this.name,
    this.mobile,
    required this.workLocation,
    required this.dailySalary,
    required this.extraHourRate,
    this.photoUrl,
  });

  factory Employee.fromJson(Map<String, dynamic> json) => Employee(
        id: json['id'],
        name: json['name'],
        mobile: json['mobile'],
        workLocation: json['work_location'],
        dailySalary: (json['daily_salary'] as num).toDouble(),
        extraHourRate: (json['extra_hour_rate'] as num).toDouble(),
        photoUrl: json['photo_url'],
      );
}
