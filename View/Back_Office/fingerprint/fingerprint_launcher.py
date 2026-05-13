import subprocess

def capture_app_output():
    # Path to your app's executable or script
    app_path = "libzkfpDemo.exe"  # Replace with your app's executable

    # Run the app and capture its output
    process = subprocess.Popen([app_path], stdout=subprocess.PIPE, stderr=subprocess.PIPE)

    # Read and print the output as the app runs
    while True:
        output = process.stdout.readline()
        if output == b'' and process.poll() is not None:
            break
        if output:
            print("Captured Data:", output.decode().strip())  # Print the fingerprint data
            # Optionally, write to a file
            with open("fingerprint_data.txt", 'a') as file:
                file.write(output.decode())
        
        # If the app writes errors to stderr, capture them as well
        error = process.stderr.readline()
        if error:
            print("Captured Error:", error.decode().strip())

if __name__ == "__main__":
    capture_app_output()
