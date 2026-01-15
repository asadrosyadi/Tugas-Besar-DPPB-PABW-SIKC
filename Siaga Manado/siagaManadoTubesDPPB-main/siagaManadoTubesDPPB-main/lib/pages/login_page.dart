import 'package:flutter/material.dart';
import 'package:siaga_manado/pages/register_page.dart';
import 'package:siaga_manado/pages/dashboard_page.dart';
import '../controllers/login_controller.dart'; 

class LoginPage extends StatefulWidget {
  @override
  _LoginPageState createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  final LoginController _controller = LoginController();

  final TextEditingController _emailController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();
  bool _isLoading = false;

  void _handleLogin() async {
    if (_emailController.text.isEmpty || _passwordController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text("Email dan Password harus diisi!"), backgroundColor: Colors.red),
      );
      return;
    }

    setState(() => _isLoading = true);

    bool success = await _controller.login(
      _emailController.text, 
      _passwordController.text
    );

    setState(() => _isLoading = false);

    if (success) {
      Navigator.pushReplacement(
        context, 
        MaterialPageRoute(builder: (context) => DashboardPage())
      );
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text("Login Gagal. Cek email/password."), backgroundColor: Colors.red),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final Color primaryDarkBlue = Color(0xFF053B73);
    final Color accentBlue = Color(0xFF91C2FF);

    return Scaffold(
      extendBodyBehindAppBar: true,
      body: Container(
        width: double.infinity,
        height: double.infinity,
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [Color(0xFFE1EEFF), Colors.white],
            stops: [0.0, 0.7],
          ),
        ),
        child: SingleChildScrollView(
          child: Column(
            children: [
              Container(
                height: 320,
                width: double.infinity,
                decoration: BoxDecoration(
                  color: accentBlue,
                  borderRadius: BorderRadius.only(
                    bottomLeft: Radius.circular(40),
                    bottomRight: Radius.circular(40),
                  ),
                  boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.2), blurRadius: 10, offset: Offset(0, 5))],
                ),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    SizedBox(height: 40),
                    Hero(
                      tag: 'logo_tag',
                      child: Container(
                        padding: EdgeInsets.all(20),
                        decoration: BoxDecoration(color: Colors.white.withOpacity(0.15), shape: BoxShape.circle),
                        child: Icon(Icons.security_rounded, size: 80, color: Colors.white),
                      ),
                    ),
                    SizedBox(height: 16),
                    Text("Siaga Manado", style: TextStyle(color: Colors.white, fontSize: 24, fontWeight: FontWeight.bold, letterSpacing: 1))
                  ],
                ),
              ),

              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 24.0, vertical: 30),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text("Login", style: TextStyle(fontSize: 32, fontWeight: FontWeight.bold, color: Color(0XFF435E7F))),
                    SizedBox(height: 8),
                    Text("Silahkan masuk untuk melanjutkan", style: TextStyle(color: Colors.grey[600], fontSize: 14)),
                    SizedBox(height: 30),

                    _buildTextField("Email", false, accentBlue, _emailController),
                    SizedBox(height: 20),
                    
                    _buildTextField("Password", true, accentBlue, _passwordController),
                    SizedBox(height: 40),

                    SizedBox(
                      width: double.infinity,
                      height: 55,
                      child: ElevatedButton(
                        onPressed: _isLoading ? null : _handleLogin, 
                        style: ElevatedButton.styleFrom(
                          backgroundColor: accentBlue,
                          elevation: 5,
                          shadowColor: accentBlue.withOpacity(0.4),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
                        ),
                        child: _isLoading 
                          ? CircularProgressIndicator(color: Colors.white)
                          : Text("Sign In", style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.white)),
                      ),
                    ),

                    SizedBox(height: 30),
                    
                    Row(
                      children: [
                        Expanded(child: Divider(thickness: 1, color: Colors.grey[300])),
                        Padding(padding: EdgeInsets.symmetric(horizontal: 10), child: Text(" Or sign in with", style: TextStyle(color: Colors.grey, fontSize: 12))),
                        Expanded(child: Divider(thickness: 1, color: Colors.grey[300])),
                      ],
                    ),
                    SizedBox(height: 20),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        _buildSocialButton(child: Icon(Icons.facebook, color: Color(0xFF1877F2), size: 28)),
                        SizedBox(width: 20),
                        _buildSocialButton(child: Icon(Icons.g_mobiledata, size: 30)),
                        SizedBox(width: 20),
                        _buildSocialButton(child: Icon(Icons.apple, color: Colors.black, size: 30)),
                      ],
                    ),

                    SizedBox(height: 30),
                    
                    Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Text("Don't have an account?", style: TextStyle(color: Colors.grey[600], fontSize: 14)),
                        GestureDetector(
                          onTap: () {
                            Navigator.of(context).push(PageRouteBuilder(
                              transitionDuration: Duration(milliseconds: 400),
                              pageBuilder: (context, animation, secondaryAnimation) => RegisterPage(),
                              transitionsBuilder: (context, animation, secondaryAnimation, child) {
                                return FadeTransition(opacity: animation, child: child);
                              },
                            ));
                          },
                          child: Text(" Register", style: TextStyle(color: primaryDarkBlue, fontWeight: FontWeight.bold, fontSize: 14)),
                        )
                      ],
                    ),
                    SizedBox(height: 20),
                  ],
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTextField(String hint, bool isPassword, Color activeColor, TextEditingController controller) {
    return Container(
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.05), blurRadius: 10, offset: Offset(0, 4))],
      ),
      child: TextField(
        controller: controller,
        obscureText: isPassword,
        decoration: InputDecoration(
          hintText: hint,
          hintStyle: TextStyle(color: Colors.grey[400]),
          contentPadding: EdgeInsets.symmetric(horizontal: 24, vertical: 20),
          border: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide.none),
          focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(16), borderSide: BorderSide(color: activeColor, width: 2)),
          filled: true,
          fillColor: Colors.white,
          prefixIcon: Icon(isPassword ? Icons.lock_outline_rounded : Icons.person_outline_rounded, color: Colors.grey[400]),
        ),
      ),
    );
  }

  Widget _buildSocialButton({required Widget child}) {
    return Container(
      height: 50, width: 50, padding: EdgeInsets.all(10),
      decoration: BoxDecoration(color: Colors.white, shape: BoxShape.circle, boxShadow: [BoxShadow(color: Colors.black.withOpacity(0.08), blurRadius: 10, offset: Offset(0, 3))]),
      child: Center(child: child),
    );
  }
}