from google import genai

#masukan api keuy di dalam client
clients = genai.client(api_key="")

#
masukan = input("mau tanya apa?")

response = clients.models.generate_contents(
    model = "gemini-2.0-flash",
    contents = masukan
)

print(response text)