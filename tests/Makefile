# Host-side tests of the RDS text path; need no FPP tree or hardware.
#   make -C tests && ./tests/rds_text_test && ./tests/rds_template_test
CXX ?= c++
all: rds_text_test rds_template_test
rds_text_test: rds_text_test.cpp ../src/RDSPacketBuilder.cpp ../src/RDSPacketBuilder.h ../src/RDSTemplate.h $(wildcard ../src/RDSCharset.h)
	$(CXX) -std=c++20 -Wall -O1 -o $@ rds_text_test.cpp ../src/RDSPacketBuilder.cpp
rds_template_test: rds_template_test.cpp ../src/RDSTemplate.h
	$(CXX) -std=c++17 -Wall -o $@ rds_template_test.cpp
clean:
	rm -f rds_text_test rds_template_test
.PHONY: all clean
