import sys
import json
import wave
from vosk import Model, KaldiRecognizer

model = Model("resources/vosk-model")
wf = wave.open(sys.argv[1], "rb")
rec = KaldiRecognizer(model, wf.getframerate())

results = []

while True:
    data = wf.readframes(4000)
    if len(data) == 0:
        break
    if rec.AcceptWaveform(data):
        results.append(json.loads(rec.Result())["text"])

# Ajoute la dernière partie
results.append(json.loads(rec.FinalResult())["text"])
print("\n".join(results))
