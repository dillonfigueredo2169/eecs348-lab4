CC=gcc
CFLAGS=-O2 -Wall -Wextra -std=c11
TARGET=main
SRCS=main.c isOdd.c

all: $(TARGET)

$(TARGET): $(SRCS)
	$(CC) $(CFLAGS) -o $(TARGET) $(SRCS)

clean:
	rm -f $(TARGET) *.o
