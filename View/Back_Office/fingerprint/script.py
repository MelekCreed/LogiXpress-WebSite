import http.server
import socketserver
import subprocess
import os

PORT = 8888
DIR = os.path.dirname(os.path.abspath(__file__))
APP_PATH = os.path.join(DIR, "libzkfpDemo.exe")

class Handler(http.server.SimpleHTTPRequestHandler):
    def do_GET(self):
        if self.path == "/launch":
            try:
                subprocess.Popen([APP_PATH], shell=True)
                self.send_response(200)
                self.end_headers()
                self.wfile.write(b"Fingerprint app launched successfully.")
            except Exception as e:
                self.send_response(500)
                self.end_headers()
                self.wfile.write(f"Error: {str(e)}".encode())
        else:
            self.send_response(404)
            self.end_headers()

if __name__ == "__main__":
    print(f"Listening on http://localhost:{PORT}/launch")
    with socketserver.TCPServer(("", PORT), Handler) as httpd:
        httpd.serve_forever()
